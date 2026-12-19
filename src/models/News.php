<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property string $tag
 * @property string $tag_icon
 * @property string $title
 * @property string|null $body
 * @property int $published_at
 */
class News extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%news}}';
    }

    public function rules(): array
    {
        return [
            [['tag', 'title', 'published_at'], 'required'],
            [['body'], 'string'],
            [['published_at'], 'integer'],
            [['tag', 'tag_icon'], 'string', 'max' => 64],
            [['title'], 'string', 'max' => 255],
        ];
    }

    public function getPublishedLabel(): string
    {
        $diff = time() - $this->published_at;
        if ($diff < 86400) {
            return 'Сегодня';
        }
        if ($diff < 2 * 86400) {
            return 'Вчера';
        }
        $days = (int) floor($diff / 86400);
        return $days . ' дн. назад';
    }
}