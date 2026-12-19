<?php

declare(strict_types=1);

namespace app\models;

use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int $attempt_id
 * @property int $question_id
 * @property int $position
 *
 * @property QuizAttempt $attempt
 * @property Question $question
 */
class AttemptQuestion extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%attempt_question}}';
    }

    public function rules(): array
    {
        return [
            [['attempt_id', 'question_id'], 'required'],
            [['attempt_id', 'question_id', 'position'], 'integer'],
        ];
    }

    public function getAttempt()
    {
        return $this->hasOne(QuizAttempt::class, ['id' => 'attempt_id']);
    }

    public function getQuestion()
    {
        return $this->hasOne(Question::class, ['id' => 'question_id']);
    }
}
