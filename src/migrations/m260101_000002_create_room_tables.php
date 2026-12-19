<?php

use yii\db\Migration;

class m260101_000002_create_room_tables extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%quiz_room}}', [
            'id'                  => $this->primaryKey(),
            'code'                => $this->string(12)->notNull()->unique(),
            'quiz_id'             => $this->integer()->notNull(),
            'host_token'          => $this->string(64)->notNull(),
            'status'              => $this->string(16)->notNull()->defaultValue('lobby'),
            'current_index'       => $this->integer()->notNull()->defaultValue(0),
            'question_started_at' => $this->integer(),
            'revealed_at'         => $this->integer(),
            'version'             => $this->integer()->notNull()->defaultValue(0),
            'created_at'          => $this->integer()->notNull(),
            'expires_at'          => $this->integer()->notNull(),
        ]);
        $this->addForeignKey(
            'fk_room_quiz',
            '{{%quiz_room}}', 'quiz_id',
            '{{%quiz}}', 'id',
            'CASCADE'
        );
        $this->createIndex('idx_room_status', '{{%quiz_room}}', 'status');

        $this->createTable('{{%room_player}}', [
            'id'           => $this->primaryKey(),
            'room_id'      => $this->integer()->notNull(),
            'token'        => $this->string(64)->notNull(),
            'name'         => $this->string(32)->notNull(),
            'score'        => $this->integer()->notNull()->defaultValue(0),
            'is_host'      => $this->boolean()->notNull()->defaultValue(false),
            'last_seen_at' => $this->integer()->notNull(),
        ]);
        $this->addForeignKey(
            'fk_player_room',
            '{{%room_player}}', 'room_id',
            '{{%quiz_room}}', 'id',
            'CASCADE'
        );
        $this->createIndex(
            'idx_player_room_token',
            '{{%room_player}}',
            ['room_id', 'token'],
            true
        );

        $this->createTable('{{%player_answer}}', [
            'id'             => $this->primaryKey(),
            'room_id'        => $this->integer()->notNull(),
            'room_player_id' => $this->integer()->notNull(),
            'question_id'    => $this->integer()->notNull(),
            'option_id'      => $this->integer()->notNull(),
            'is_correct'     => $this->boolean()->notNull()->defaultValue(false),
            'answered_at'    => $this->integer()->notNull(),
        ]);
        $this->addForeignKey(
            'fk_answer_player',
            '{{%player_answer}}', 'room_player_id',
            '{{%room_player}}', 'id',
            'CASCADE'
        );
        $this->createIndex(
            'idx_answer_player_question',
            '{{%player_answer}}',
            ['room_player_id', 'question_id'],
            true
        );
        $this->createIndex(
            'idx_answer_room_question',
            '{{%player_answer}}',
            ['room_id', 'question_id']
        );

        $this->createTable('{{%quiz_attempt}}', [
            'id'          => $this->primaryKey(),
            'quiz_id'     => $this->integer()->notNull(),
            'token'       => $this->string(64)->notNull(),
            'score'       => $this->integer()->notNull()->defaultValue(0),
            'total'       => $this->integer()->notNull()->defaultValue(0),
            'started_at'  => $this->integer()->notNull(),
            'finished_at' => $this->integer(),
        ]);
        $this->createIndex('idx_attempt_token', '{{%quiz_attempt}}', 'token');

        $this->createTable('{{%attempt_answer}}', [
            'id'          => $this->primaryKey(),
            'attempt_id'  => $this->integer()->notNull(),
            'question_id' => $this->integer()->notNull(),
            'option_id'   => $this->integer()->notNull(),
            'is_correct'  => $this->boolean()->notNull()->defaultValue(false),
        ]);
        $this->addForeignKey(
            'fk_attanswer_attempt',
            '{{%attempt_answer}}', 'attempt_id',
            '{{%quiz_attempt}}', 'id',
            'CASCADE'
        );
        $this->createIndex(
            'idx_attanswer_unique',
            '{{%attempt_answer}}',
            ['attempt_id', 'question_id'],
            true
        );
    }

    public function safeDown()
    {
        $this->dropTable('{{%attempt_answer}}');
        $this->dropTable('{{%quiz_attempt}}');
        $this->dropTable('{{%player_answer}}');
        $this->dropTable('{{%room_player}}');
        $this->dropTable('{{%quiz_room}}');
    }
}