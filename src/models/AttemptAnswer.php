<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int $attempt_id
 * @property int $question_id
 * @property int $option_id
 * @property int $is_correct
 */
class AttemptAnswer extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%attempt_answer}}';
    }

    public function rules(): array
    {
        return [
            [['attempt_id', 'question_id', 'option_id'], 'required'],
            [['attempt_id', 'question_id', 'option_id', 'is_correct'], 'integer'],
        ];
    }
}