<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property string $code
 * @property int $quiz_id
 * @property string|null $question_ids
 * @property int $question_time
 * @property string $host_token
 * @property string $status
 * @property int $current_index
 * @property int|null $question_started_at
 * @property int|null $revealed_at
 * @property int $version
 * @property int $created_at
 * @property int $expires_at
 *
 * @property Quiz $quiz
 * @property RoomPlayer[] $players
 */
class QuizRoom extends ActiveRecord
{
    public const STATUS_LOBBY    = 'lobby';
    public const STATUS_PLAYING  = 'playing';
    public const STATUS_FINISHED = 'finished';

    public static function tableName(): string
    {
        return '{{%quiz_room}}';
    }

    public function rules(): array
    {
        return [
            [['code', 'quiz_id', 'host_token', 'created_at', 'expires_at'], 'required'],
            [['quiz_id', 'question_time', 'current_index', 'version', 'created_at', 'expires_at'], 'integer'],
            [['code', 'host_token'], 'string', 'max' => 64],
            [['status'], 'string', 'max' => 16],
            [['question_ids'], 'string'],
            [['question_started_at', 'revealed_at'], 'safe'],
        ];
    }

    public function getQuiz()
    {
        return $this->hasOne(Quiz::class, ['id' => 'quiz_id']);
    }

    public function getPlayers()
    {
        return $this->hasMany(RoomPlayer::class, ['room_id' => 'id'])
            ->orderBy(['id' => SORT_ASC]);
    }

    /**
     * Увеличивает версию — используется для polling-синхронизации.
     */
    public function touch(): void
    {
        $this->version++;
        $this->save(false);
    }
}
