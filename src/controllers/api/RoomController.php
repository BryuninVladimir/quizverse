<?php

namespace app\controllers\api;

use app\models\Quiz;
use app\services\RoomService;
use yii\helpers\Url;
use yii\web\NotFoundHttpException;

class RoomController extends BaseApiController
{
    private RoomService $service;

    public function init(): void
    {
        parent::init();
        $this->service = new RoomService();
    }

    public function actionCreate(): array
    {
        $body   = $this->bodyParams();
        $quizId = (int) ($body['quizId'] ?? 0);
        $name   = (string) ($body['name'] ?? 'Хост');

        $quiz = Quiz::find()
            ->where(['id' => $quizId, 'is_active' => 1])
            ->one();
        if (!$quiz) {
            throw new NotFoundHttpException('Квиз не найден');
        }

        $room = $this->service->createRoom($quiz, $this->token(), mb_substr($name, 0, 20), [
            'questionCount' => $body['questionCount'] ?? $body['count'] ?? null,
            'questionTime' => $body['questionTime'] ?? $body['time'] ?? null,
            'difficulties' => $body['difficulties'] ?? $body['difficulty'] ?? null,
        ]);

        return [
            'code' => $room->code,
            'url'  => Url::to(['/room/view', 'code' => $room->code], 'https'),
        ];
    }

    public function actionJoin(string $code): array
    {
        $body = $this->bodyParams();
        $room = $this->service->findRoom($code);
        $this->service->join($room, $this->token(), (string) ($body['name'] ?? 'Игрок'));
        return ['ok' => true];
    }

    public function actionState(string $code): array
    {
        $room = $this->service->findRoom($code);
        return $this->service->state($room, $this->token());
    }

    public function actionStart(string $code): array
    {
        $room = $this->service->findRoom($code);
        $this->service->start($room, $this->token());
        return ['ok' => true];
    }

    public function actionAnswer(string $code): array
    {
        $room     = $this->service->findRoom($code);
        $body     = $this->bodyParams();
        $optionId = (int) ($body['optionId'] ?? 0);
        return $this->service->answer($room, $this->token(), $optionId);
    }

    public function actionFinish(string $code): array
    {
        $room = $this->service->findRoom($code);
        $this->service->finish($room, $this->token());
        return ['ok' => true];
    }
}
