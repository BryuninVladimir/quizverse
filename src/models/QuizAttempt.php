<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int $quiz_id
 * @property string $token
 * @property int $score
 * @property int $total
 * @property int $started_at
 * @property int|null $finished_at
 *
 * @property AttemptAnswer[] $answers
 */
class QuizAttempt extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%quiz_attempt}}';
    }

    public function rules(): array
    {
        return [
            [['quiz_id', 'token', 'total', 'started_at'], 'required'],
            [['quiz_id', 'score', 'total', 'started_at', 'finished_at'], 'integer'],
            [['token'], 'string', 'max' => 64],
        ];
    }

    public function getAnswers()
    {
        return $this->hasMany(AttemptAnswer::class, ['attempt_id' => 'id']);
    }

    /**
     * Связь: вопросы, выданные в этой попытке (в порядке позиций).
     */
    public function getAttemptQuestions()
    {
        return $this->hasMany(AttemptQuestion::class, ['attempt_id' => 'id'])
            ->orderBy(['position' => SORT_ASC]);
    }

    /**
     * Связь: сами объекты Question для этой попытки.
     */
    public function getQuestions()
    {
        return $this->hasMany(Question::class, ['id' => 'question_id'])
            ->via('attemptQuestions');
    }
}
