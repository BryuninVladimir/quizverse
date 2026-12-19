<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int $room_id
 * @property int $room_player_id
 * @property int $question_id
 * @property int $option_id
 * @property int $is_correct
 * @property int $answered_at
 */
class PlayerAnswer extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%player_answer}}';
    }

    public function rules(): array
    {
        return [
            [['room_id', 'room_player_id', 'question_id', 'option_id', 'answered_at'], 'required'],
            [['room_id', 'room_player_id', 'question_id', 'option_id', 'is_correct', 'answered_at'], 'integer'],
        ];
    }
}