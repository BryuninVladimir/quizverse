<?php

use yii\db\Migration;

class m260101_000012_refresh_quiz_room_schema_cache extends Migration
{
    public function safeUp(): void
    {
        Yii::$app->db->schema->refresh();
    }

    public function safeDown(): void
    {
        Yii::$app->db->schema->refresh();
    }
}
