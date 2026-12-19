<?php

use yii\db\Migration;

class m260101_000010_localize_quiz_images extends Migration
{
    public function safeUp()
    {
        $this->execute(<<<'SQL'
UPDATE {{%quiz}}
SET banner = CONCAT('/images/topics/', slug, '.png')
WHERE slug IN ('history', 'science', 'art', 'geography', 'literature', 'space')
  AND banner LIKE 'http%'
SQL);

        $this->execute(<<<'SQL'
UPDATE {{%question}} q
INNER JOIN {{%quiz}} z ON z.id = q.quiz_id
SET q.image = CONCAT('/images/topics/', z.slug, '.png')
WHERE z.slug IN ('history', 'science', 'art', 'geography', 'literature', 'space')
  AND q.image LIKE 'http%'
SQL);
    }

    public function safeDown()
    {
        // Image URLs are intentionally localized and cannot be restored safely.
    }
}
