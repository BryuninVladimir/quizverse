<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int $question_id
 * @property string $text
 * @property int $is_correct
 * @property int $position
 *
 * @property Question $question
 */
class QuestionOption extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%question_option}}';
    }

    public function rules(): array
    {
        return [
            [['question_id', 'text'], 'required'],
            [['question_id', 'position', 'is_correct'], 'integer'],
            [['text'], 'string', 'max' => 255],
        ];
    }

    public function getQuestion()
    {
        return $this->hasOne(Question::class, ['id' => 'question_id']);
    }
}