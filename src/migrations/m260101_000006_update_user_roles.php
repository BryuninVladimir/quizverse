<?php

use yii\db\Migration;

class m260101_000006_update_user_roles extends Migration
{
    public function safeUp()
    {
        // 1. Меняем дефолт с 'player' на 'user'
        $this->alterColumn('{{%user}}', 'role', $this->string(32)->notNull()->defaultValue('user'));

        // 2. Конвертируем старые значения
        $this->update('{{%user}}', ['role' => 'user'], ['role' => 'player']);
        // 'admin' остаётся как есть

        // 3. Индекс для фильтрации по роли
        $this->createIndex('idx_user_role', '{{%user}}', 'role');
    }

    public function safeDown()
    {
        $this->dropIndex('idx_user_role', '{{%user}}');
        $this->update('{{%user}}', ['role' => 'player'], ['role' => 'user']);
        $this->alterColumn('{{%user}}', 'role', $this->string(32)->notNull()->defaultValue('player'));
    }
}
