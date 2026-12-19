<?php

use yii\db\Migration;

class m260101_000001_create_quiz_tables extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%quiz}}', [
            'id'          => $this->primaryKey(),
            'slug'        => $this->string(64)->notNull()->unique(),
            'title'       => $this->string(128)->notNull(),
            'description' => $this->text(),
            'banner'      => $this->string(255),
            'icon'        => $this->string(64)->notNull()->defaultValue('fa-bolt'),
            'theme_color' => $this->string(16)->notNull()->defaultValue('#8b5cf6'),
            'difficulty'  => $this->string(16)->notNull()->defaultValue('medium'),
            'time_limit'  => $this->smallInteger()->notNull()->defaultValue(30),
            'is_active'   => $this->boolean()->notNull()->defaultValue(true),
            'sort'        => $this->integer()->notNull()->defaultValue(0),
            'created_at'  => $this->integer()->notNull(),
            'updated_at'  => $this->integer()->notNull(),
        ]);

        $this->createTable('{{%question}}', [
            'id'       => $this->primaryKey(),
            'quiz_id'  => $this->integer()->notNull(),
            'text'     => $this->text()->notNull(),
            'image'    => $this->string(255),
            'position' => $this->integer()->notNull()->defaultValue(0),
        ]);
        $this->addForeignKey(
            'fk_question_quiz',
            '{{%question}}', 'quiz_id',
            '{{%quiz}}', 'id',
            'CASCADE'
        );

        $this->createTable('{{%question_option}}', [
            'id'          => $this->primaryKey(),
            'question_id' => $this->integer()->notNull(),
            'text'        => $this->string(255)->notNull(),
            'is_correct'  => $this->boolean()->notNull()->defaultValue(false),
            'position'    => $this->integer()->notNull()->defaultValue(0),
        ]);
        $this->addForeignKey(
            'fk_option_question',
            '{{%question_option}}', 'question_id',
            '{{%question}}', 'id',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        $this->dropTable('{{%question_option}}');
        $this->dropTable('{{%question}}');
        $this->dropTable('{{%quiz}}');
    }
}