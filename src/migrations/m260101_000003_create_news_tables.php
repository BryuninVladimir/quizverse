<?php

use yii\db\Migration;

class m260101_000003_create_news_tables extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%news}}', [
            'id'           => $this->primaryKey(),
            'tag'          => $this->string(64)->notNull(),
            'tag_icon'     => $this->string(64)->notNull()->defaultValue('fa-star'),
            'title'        => $this->string(255)->notNull(),
            'body'         => $this->text(),
            'published_at' => $this->integer()->notNull(),
        ]);
        $this->createIndex('idx_news_published', '{{%news}}', 'published_at');
    }

    public function safeDown()
    {
        $this->dropTable('{{%news}}');
    }
}
