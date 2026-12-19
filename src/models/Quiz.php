<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property string $slug
 * @property string $title
 * @property string|null $description
 * @property string|null $banner
 * @property string $icon
 * @property string $theme_color
 * @property string $difficulty
 * @property int $time_limit
 * @property int $is_active
 * @property int $sort
 * @property int $created_at
 * @property int $updated_at
 *
 * @property Question[] $questions
 */
class Quiz extends ActiveRecord
{
    public const DIFFICULTY = [
        'easy'   => 'Легкий',
        'medium' => 'Средний',
        'hard'   => 'Сложный',
    ];

    public static function tableName(): string
    {
        return '{{%quiz}}';
    }

    public function rules(): array
    {
        return [
            [['slug', 'title'], 'required'],
            [['description'], 'string'],
            [['time_limit', 'sort', 'is_active', 'created_at', 'updated_at'], 'integer'],
            [['slug', 'title', 'banner', 'icon', 'theme_color', 'difficulty'], 'string', 'max' => 255],
            [['slug'], 'unique'],
        ];
    }

    public function getQuestions()
    {
        return $this->hasMany(Question::class, ['quiz_id' => 'id'])
            ->orderBy(['position' => SORT_ASC, 'id' => SORT_ASC]);
    }

    public function getDifficultyLabel(): string
    {
        return self::DIFFICULTY[$this->difficulty] ?? $this->difficulty;
    }

    public function getDifficultyClass(): string
    {
        return 'diff-' . $this->difficulty;
    }

    /**
     * Публичное представление без правильных ответов.
     */
    public function toPublicArray(): array
    {
        return [
            'id'             => (int) $this->id,
            'slug'           => $this->slug,
            'title'          => $this->title,
            'description'    => $this->description,
            'banner'         => $this->banner,
            'icon'           => $this->icon,
            'themeColor'     => $this->theme_color,
            'difficulty'     => $this->difficulty,
            'questionsCount' => (int) count($this->questions),
            'timeLimit'      => (int) $this->time_limit,
        ];
    }
}