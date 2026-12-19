<?php

use yii\db\Migration;

class m260101_000008_create_attempt_question_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%attempt_question}}', [
            'id' => $this->primaryKey(),
            'attempt_id' => $this->integer()->notNull(),
            'question_id' => $this->integer()->notNull(),
            'position' => $this->integer()->notNull()->defaultValue(0),
        ]);

        $this->addForeignKey(
            'fk_aq_attempt',
            '{{%attempt_question}}', 'attempt_id',
            '{{%quiz_attempt}}', 'id',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk_aq_question',
            '{{%attempt_question}}', 'question_id',
            '{{%question}}', 'id',
            'CASCADE'
        );
        $this->createIndex(
            'idx_aq_unique',
            '{{%attempt_question}}',
            ['attempt_id', 'question_id'],
            true
        );
        $this->createIndex(
            'idx_aq_position',
            '{{%attempt_question}}',
            ['attempt_id', 'position']
        );
    }

    public function safeDown()
    {
        $this->dropTable('{{%attempt_question}}');
    }
}
