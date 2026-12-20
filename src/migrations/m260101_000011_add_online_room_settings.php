<?php

use yii\db\Migration;

class m260101_000011_add_online_room_settings extends Migration
{
    public function safeUp(): void
    {
        $this->addColumn('{{%quiz_room}}', 'question_ids', $this->text()->null());
        $this->addColumn('{{%quiz_room}}', 'question_time', $this->integer()->notNull()->defaultValue(30));
        Yii::$app->db->schema->refresh();
    }

    public function safeDown(): void
    {
        $this->dropColumn('{{%quiz_room}}', 'question_time');
        $this->dropColumn('{{%quiz_room}}', 'question_ids');
        Yii::$app->db->schema->refresh();
    }
}
