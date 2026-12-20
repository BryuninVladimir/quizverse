<?php

namespace app\services;

use app\models\{
    PlayerAnswer,
    Question,
    Quiz,
    QuizRoom,
    RoomPlayer
};
use Yii;
use yii\web\NotFoundHttpException;

class RoomService
{
    public const REVEAL_DELAY = 4;
    public const ROOM_TTL     = 7200;
    public const MAX_PLAYERS  = 20;

    public function createRoom(Quiz $quiz, string $hostToken, string $hostName, array $settings = []): QuizRoom
    {
        $availableQuestions = $quiz->getQuestions()->with('options')->all();
        $settings = GameSettings::normalize($settings, count($availableQuestions));
        $selectedQuestions = GameSettings::selectQuestions($availableQuestions, $settings);
        $questionIds = array_map(static function (Question $question): int {
            return (int) $question->id;
        }, $selectedQuestions);

        $room = new QuizRoom([
            'code'       => $this->uniqueCode(),
            'quiz_id'    => $quiz->id,
            'question_ids' => json_encode($questionIds, JSON_THROW_ON_ERROR),
            'question_time' => $settings['questionTime'],
            'host_token' => $hostToken,
            'status'     => QuizRoom::STATUS_LOBBY,
            'created_at' => time(),
            'expires_at' => time() + self::ROOM_TTL,
        ]);
        if (!$room->save(false)) {
            throw new \RuntimeException('Не удалось создать комнату');
        }

        $this->upsertPlayer($room, $hostToken, $hostName, true);
        $room->refresh();

        return $room;
    }

    public function join(QuizRoom $room, string $token, string $name): RoomPlayer
    {
        if ($room->status !== QuizRoom::STATUS_LOBBY) {
            throw new \DomainException('Игра уже началась');
        }

        $existing = $this->findPlayer($room, $token);
        if (!$existing) {
            $count = (int) RoomPlayer::find()->where(['room_id' => $room->id])->count();
            if ($count >= self::MAX_PLAYERS) {
                throw new \DomainException('Комната заполнена');
            }
        }

        $name = mb_substr(trim($name), 0, 20);
        if ($name === '') {
            throw new \DomainException('Введите имя');
        }

        $player = $this->upsertPlayer($room, $token, $name, $token === $room->host_token);
        $room->touch();

        return $player;
    }

    public function state(QuizRoom $room, string $token): array
    {
        $quiz = null;
        if ($room->status === QuizRoom::STATUS_PLAYING && $room->question_started_at) {
            $quiz = Quiz::find()
                ->with(['questions.options'])
                ->where(['id' => $room->quiz_id])
                ->one();
        }

        $this->sync($room, $quiz);
        $room->refresh();

        /** @var Quiz $quiz */
        $quiz = $quiz ?? Quiz::find()
            ->with(['questions.options'])
            ->where(['id' => $room->quiz_id])
            ->one();

        $player = $this->findPlayer($room, $token);
        if ($player) {
            $player->updateAttributes(['last_seen_at' => time()]);
        }

        $questions = $this->selectedQuestions($room, $quiz);
        $index     = (int) $room->current_index;
        $question  = $questions[$index] ?? null;
        $revealed  = $room->revealed_at !== null;

        $answeredIds = [];
        if ($question) {
            $answeredIds = PlayerAnswer::find()
                ->select('room_player_id')
                ->where(['room_id' => $room->id, 'question_id' => $question->id])
                ->column();
            $answeredIds = array_map('intval', $answeredIds);
        }

        $correctOptionId = null;
        if ($revealed && $question) {
            $correct = $question->getCorrectOption();
            $correctOptionId = $correct ? (int) $correct->id : null;
        }

        $playersOut = [];
        foreach ($room->players as $p) {
            $playersOut[] = [
                'id'     => (int) $p->id,
                'name'   => $p->name,
                'score'  => (int) $p->score,
                'isHost' => (bool) $p->is_host,
                'isMe'   => $p->token === $token,
            ];
        }

        $quizData = $quiz->toPublicArray();
        $quizData['questionsCount'] = count($questions);
        $quizData['timeLimit'] = (int) $room->question_time;

        $deadline = null;
        if ($room->question_started_at) {
            $deadline = ($room->question_started_at + (int) $room->question_time) * 1000;
        }

        return [
            'version'         => (int) $room->version,
            'status'          => $room->status,
            'code'            => $room->code,
            'index'           => $index,
            'total'           => count($questions),
            'quiz'            => $quizData,
            'players'         => $playersOut,
            'question'        => $question ? $question->toPublicArray() : null,
            'deadline'        => $deadline,
            'revealed'        => $revealed,
            'correctOptionId' => $correctOptionId,
            'answeredCount'   => count($answeredIds),
            'youAnswered'     => $player ? in_array((int) $player->id, $answeredIds, true) : false,
            'you'             => $player ? [
                'id'     => (int) $player->id,
                'score'  => (int) $player->score,
                'isHost' => (bool) $player->is_host,
                'name'   => $player->name,
            ] : null,
        ];
    }

    public function start(QuizRoom $room, string $token): void
    {
        if ($room->host_token !== $token) {
            throw new \DomainException('Только хост может начать игру');
        }
        if ($room->status !== QuizRoom::STATUS_LOBBY) {
            return;
        }

        $quiz = Quiz::find()->with('questions')->where(['id' => $room->quiz_id])->one();
        if (!$quiz || count($this->selectedQuestions($room, $quiz)) === 0) {
            throw new \DomainException('В квизе нет вопросов');
        }

        $room->status = QuizRoom::STATUS_PLAYING;
        $this->startQuestion($room, 0);
    }

    public function answer(QuizRoom $room, string $token, int $optionId): array
    {
        $this->sync($room);
        $room->refresh();

        if ($room->status !== QuizRoom::STATUS_PLAYING || $room->revealed_at !== null) {
            throw new \DomainException('Приём ответов закрыт');
        }

        $player = $this->findPlayer($room, $token);
        if (!$player) {
            throw new \DomainException('Игрок не найден в комнате');
        }

        $quiz = Quiz::find()->with('questions.options')->where(['id' => $room->quiz_id])->one();
        $questions = $this->selectedQuestions($room, $quiz);
        $question = $questions[(int) $room->current_index] ?? null;
        if (!$question) {
            throw new \DomainException('Вопрос не найден');
        }

        $option = null;
        foreach ($question->options as $o) {
            if ((int) $o->id === $optionId) {
                $option = $o;
                break;
            }
        }
        if (!$option) {
            throw new \DomainException('Некорректный вариант ответа');
        }

        $answer = PlayerAnswer::findOne([
            'room_player_id' => $player->id,
            'question_id'    => $question->id,
        ]);
        if (!$answer) {
            $answer = new PlayerAnswer([
                'room_id'        => $room->id,
                'room_player_id' => $player->id,
                'question_id'    => $question->id,
            ]);
        }
        $answer->option_id   = $option->id;
        $answer->is_correct  = (bool) $option->is_correct;
        $answer->answered_at = time();
        $answer->save(false);

        $room->touch();
        $this->sync($room);

        return ['ok' => true];
    }

    public function finish(QuizRoom $room, string $token): void
    {
        if ($room->host_token !== $token) {
            throw new \DomainException('Только хост может завершить игру');
        }
        $this->finishRoom($room);
    }

    public function findPlayer(QuizRoom $room, string $token): ?RoomPlayer
    {
        return RoomPlayer::findOne(['room_id' => $room->id, 'token' => $token]);
    }

    public function findRoom(string $code): QuizRoom
    {
        $code = strtoupper(trim($code));
        $room = QuizRoom::findOne(['code' => $code]);
        if (!$room || $room->expires_at < time()) {
            throw new NotFoundHttpException('Комната не найдена или истекла');
        }
        return $room;
    }

    private function sync(QuizRoom $room, ?Quiz $quiz = null): void
    {
        if ($room->status !== QuizRoom::STATUS_PLAYING || !$room->question_started_at) {
            return;
        }

        $quiz = $quiz ?? Quiz::find()->with('questions.options')->where(['id' => $room->quiz_id])->one();
        $questions = $this->selectedQuestions($room, $quiz);
        $question = $questions[(int) $room->current_index] ?? null;
        if (!$question) {
            $this->finishRoom($room);
            return;
        }

        $deadline = (int) $room->question_started_at + (int) $room->question_time;

        if ($room->revealed_at === null) {
            $answered = (int) PlayerAnswer::find()
                ->where(['room_id' => $room->id, 'question_id' => $question->id])
                ->count();
            $total = (int) RoomPlayer::find()->where(['room_id' => $room->id])->count();

            if (time() >= $deadline || ($total > 0 && $answered >= $total)) {
                $this->reveal($room, $question);
            }
            return;
        }

        if (time() >= $room->revealed_at + self::REVEAL_DELAY) {
            if ((int) $room->current_index + 1 < count($questions)) {
                $this->startQuestion($room, (int) $room->current_index + 1);
            } else {
                $this->finishRoom($room);
            }
        }
    }

    private function startQuestion(QuizRoom $room, int $index): void
    {
        $room->current_index       = $index;
        $room->question_started_at = time();
        $room->revealed_at         = null;
        $room->touch();
    }

    private function reveal(QuizRoom $room, Question $question): void
    {
        $correctAnswers = PlayerAnswer::find()
            ->where([
                'room_id'     => $room->id,
                'question_id' => $question->id,
                'is_correct'  => 1,
            ])
            ->all();

        foreach ($correctAnswers as $a) {
            RoomPlayer::updateAllCounters(['score' => 1], ['id' => $a->room_player_id]);
        }

        $room->revealed_at = time();
        $room->touch();
    }

    private function finishRoom(QuizRoom $room): void
    {
        $room->status = QuizRoom::STATUS_FINISHED;
        $room->touch();
    }

    private function upsertPlayer(QuizRoom $room, string $token, string $name, bool $isHost): RoomPlayer
    {
        $player = RoomPlayer::findOne(['room_id' => $room->id, 'token' => $token]);
        if (!$player) {
            $player = new RoomPlayer([
                'room_id' => $room->id,
                'token'   => $token,
            ]);
        }
        $player->name         = $name;
        $player->is_host      = $isHost ? 1 : 0;
        $player->last_seen_at = time();
        if (!$player->save(false)) {
            throw new \RuntimeException('Не удалось сохранить игрока');
        }
        return $player;
    }

    private function uniqueCode(): string
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        for ($i = 0; $i < 20; $i++) {
            $code = '';
            for ($j = 0; $j < 6; $j++) {
                $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
            }
            if (!QuizRoom::find()->where(['code' => $code])->exists()) {
                return $code;
            }
        }
        throw new \RuntimeException('Не удалось сгенерировать код комнаты');
    }

    /**
     * @return Question[]
     */
    private function selectedQuestions(QuizRoom $room, Quiz $quiz): array
    {
        $questionIds = json_decode((string) $room->question_ids, true);
        if (!is_array($questionIds) || !$questionIds) {
            return $quiz->questions;
        }

        $questionsById = [];
        foreach ($quiz->questions as $question) {
            $questionsById[(int) $question->id] = $question;
        }

        $selected = [];
        foreach ($questionIds as $questionId) {
            if (isset($questionsById[(int) $questionId])) {
                $selected[] = $questionsById[(int) $questionId];
            }
        }

        return $selected ?: $quiz->questions;
    }
}
