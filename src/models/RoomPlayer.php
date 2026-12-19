<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int $room_id
 * @property string $token
 * @property string $name
 * @property int $score
 * @property int $is_host
 * @property int $last_seen_at
 *
 * @property QuizRoom $room
 * @property PlayerAnswer[] $answers
 */
class RoomPlayer extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%room_player}}';
    }

    public function rules(): array
    {
        return [
            [['room_id', 'token', 'name', 'last_seen_at'], 'required'],
            [['room_id', 'score', 'is_host', 'last_seen_at'], 'integer'],
            [['token'], 'string', 'max' => 64],
            [['name'], 'string', 'max' => 32],
        ];
    }

    public function getRoom()
    {
        return $this->hasOne(QuizRoom::class, ['id' => 'room_id']);
    }

    public function getAnswers()
    {
        return $this->hasMany(PlayerAnswer::class, ['room_player_id' => 'id']);
    }
}