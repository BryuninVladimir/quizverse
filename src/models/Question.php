<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int $quiz_id
 * @property string $text
 * @property string|null $image
 * @property int $position
 * @property string $difficulty
 *
 * @property Quiz $quiz
 * @property QuestionOption[] $options
 * @property QuestionOption|null $correctOption
 */
class Question extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%question}}';
    }

    public function rules(): array
    {
        return [
            [['quiz_id', 'text'], 'required'],
            [['quiz_id', 'position'], 'integer'],
            [['text', 'difficulty'], 'string'],
            [['image'], 'string', 'max' => 255],
        ];
    }

    public function getQuiz()
    {
        return $this->hasOne(Quiz::class, ['id' => 'quiz_id']);
    }

    public function getOptions()
    {
        return $this->hasMany(QuestionOption::class, ['question_id' => 'id'])
            ->orderBy(['position' => SORT_ASC, 'id' => SORT_ASC]);
    }

    public function getCorrectOption(): ?QuestionOption
    {
        return $this->getOptions()->andWhere(['is_correct' => 1])->one();
    }

    /**
     * @return array{id:int,text:string,image:?string,options:array<int,array{id:int,text:string}>}
     */
    public function toPublicArray(): array
    {
        $options = [];
        foreach ($this->options as $o) {
            $options[] = ['id' => (int) $o->id, 'text' => $o->text];
        }
        return [
            'id'      => (int) $this->id,
            'text'    => $this->text,
            'image'   => $this->image,
            'options' => $options,
        ];
    }
}
