<?php

use yii\db\Migration;

class m260101_000009_add_difficulty_to_questions extends Migration
{
    public function safeUp()
    {
        // Добавляем поле сложности к вопросам (по умолчанию 'medium')
        $this->addColumn('{{%question}}', 'difficulty', $this->string(16)->notNull()->defaultValue('medium'));
        $this->createIndex('idx_question_difficulty', '{{%question}}', ['quiz_id', 'difficulty']);
    }

    public function safeDown()
    {
        $this->dropIndex('idx_question_difficulty', '{{%question}}');
        $this->dropColumn('{{%question}}', 'difficulty');
    }
}
