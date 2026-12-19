<?php

use yii\db\Migration;

class m260101_000004_seed_quiz_data extends Migration
{
    public function safeUp()
    {
        $now = time();

        $quizzes = [
            [
                'slug' => 'history', 'title' => 'История России',
                'description' => 'От Древней Руси до XX века. Ключевые события, личности и культурные достижения. Проверьте, насколько хорошо вы знаете историю своей страны.',
                'banner' => '/images/topics/history.png',
                'icon' => 'fa-landmark', 'theme_color' => '#d4a574',
                'difficulty' => 'medium', 'time_limit' => 30, 'sort' => 10,
            ],
            [
                'slug' => 'science', 'title' => 'Наука и технологии',
                'description' => 'Физика, химия, биология и современные открытия. Проверь научную интуицию и знания об устройстве мира.',
                'banner' => '/images/topics/science.png',
                'icon' => 'fa-flask', 'theme_color' => '#34d399',
                'difficulty' => 'easy', 'time_limit' => 30, 'sort' => 20,
            ],
            [
                'slug' => 'art', 'title' => 'Мировое искусство',
                'description' => 'Живопись, скульптура, архитектура. Узнай шедевры и их создателей, интересные факты из мира искусства.',
                'banner' => '/images/topics/art.png',
                'icon' => 'fa-palette', 'theme_color' => '#f472b6',
                'difficulty' => 'hard', 'time_limit' => 30, 'sort' => 30,
            ],
            [
                'slug' => 'geography', 'title' => 'География мира',
                'description' => 'Страны, столицы, океаны и горы. Путешествуй по карте не выходя из дома.',
                'banner' => '/images/topics/geography.png',
                'icon' => 'fa-globe', 'theme_color' => '#2dd4bf',
                'difficulty' => 'easy', 'time_limit' => 30, 'sort' => 40,
            ],
            [
                'slug' => 'literature', 'title' => 'Литература',
                'description' => 'Классика и современность. Герои, сюжеты, авторы — от Пушкина до Набокова.',
                'banner' => '/images/topics/literature.png',
                'icon' => 'fa-book-open', 'theme_color' => '#fbbf24',
                'difficulty' => 'medium', 'time_limit' => 30, 'sort' => 50,
            ],
            [
                'slug' => 'space', 'title' => 'Космос',
                'description' => 'Планеты, звёзды, галактики и исследования Вселенной. Отправься в межзвёздное путешествие.',
                'banner' => '/images/topics/space.png',
                'icon' => 'fa-rocket', 'theme_color' => '#a855f7',
                'difficulty' => 'hard', 'time_limit' => 30, 'sort' => 60,
            ],
        ];

        $questionsBySlug = [
            'history' => [
                ['text' => 'В каком году произошло Крещение Руси?', 'options' => ['988 год', '1054 год', '1147 год', '1237 год'], 'correct' => 0, 'image' => '/images/topics/history.png'],
                ['text' => 'Кто был первым царём всея Руси?', 'options' => ['Иван Грозный', 'Пётр I', 'Борис Годунов', 'Алексей Михайлович'], 'correct' => 0, 'image' => '/images/topics/history.png'],
                ['text' => 'В каком году началась Отечественная война с Наполеоном?', 'options' => ['1812 год', '1805 год', '1825 год', '1815 год'], 'correct' => 0, 'image' => '/images/topics/history.png'],
            ],
            'science' => [
                ['text' => 'Какой химический элемент обозначается символом «O»?', 'options' => ['Золото', 'Кислород', 'Осмий', 'Олово'], 'correct' => 1, 'image' => '/images/topics/science.png'],
                ['text' => 'Какая планета Солнечной системы самая горячая?', 'options' => ['Меркурий', 'Венера', 'Марс', 'Юпитер'], 'correct' => 1, 'image' => '/images/topics/science.png'],
                ['text' => 'Как называется процесс деления клетки?', 'options' => ['Митоз', 'Мейоз', 'Осмос', 'Фотосинтез'], 'correct' => 0, 'image' => '/images/topics/science.png'],
            ],
            'art' => [
                ['text' => 'Кто написал картину «Звёздная ночь»?', 'options' => ['Клод Моне', 'Винсент Ван Гог', 'Пабло Пикассо', 'Сальвадор Дали'], 'correct' => 1, 'image' => '/images/topics/art.png'],
                ['text' => 'В каком музее хранится «Мона Лиза»?', 'options' => ['Эрмитаж', 'Лувр', 'Уффици', 'Прадо'], 'correct' => 1, 'image' => '/images/topics/art.png'],
                ['text' => 'Кто создал статую «Давид»?', 'options' => ['Микеланджело', 'Донателло', 'Рафаэль', 'Бернини'], 'correct' => 0, 'image' => '/images/topics/art.png'],
            ],
            'geography' => [
                ['text' => 'Какая самая длинная река в мире?', 'options' => ['Амазонка', 'Нил', 'Янцзы', 'Миссисипи'], 'correct' => 0, 'image' => '/images/topics/geography.png'],
                ['text' => 'Столица Австралии?', 'options' => ['Сидней', 'Мельбурн', 'Канберра', 'Брисбен'], 'correct' => 2, 'image' => '/images/topics/geography.png'],
                ['text' => 'Какой океан самый большой?', 'options' => ['Атлантический', 'Индийский', 'Тихий', 'Северный Ледовитый'], 'correct' => 2, 'image' => '/images/topics/geography.png'],
            ],
            'literature' => [
                ['text' => 'Кто написал роман «Мастер и Маргарита»?', 'options' => ['Лев Толстой', 'Фёдор Достоевский', 'Михаил Булгаков', 'Антон Чехов'], 'correct' => 2, 'image' => '/images/topics/literature.png'],
                ['text' => 'Автор «Евгения Онегина»?', 'options' => ['Лермонтов', 'Пушкин', 'Гоголь', 'Тургенев'], 'correct' => 1, 'image' => '/images/topics/literature.png'],
                ['text' => 'Кто написал «Преступление и наказание»?', 'options' => ['Толстой', 'Достоевский', 'Чехов', 'Бунин'], 'correct' => 1, 'image' => '/images/topics/literature.png'],
            ],
            'space' => [
                ['text' => 'Какая планета Солнечной системы самая большая?', 'options' => ['Сатурн', 'Юпитер', 'Нептун', 'Земля'], 'correct' => 1, 'image' => '/images/topics/space.png'],
                ['text' => 'Что такое чёрная дыра?', 'options' => ['Погасшая звезда', 'Область с огромной гравитацией', 'Туманность', 'Скопление астероидов'], 'correct' => 1, 'image' => '/images/topics/space.png'],
                ['text' => 'Первая планета от Солнца?', 'options' => ['Венера', 'Меркурий', 'Марс', 'Земля'], 'correct' => 1, 'image' => '/images/topics/space.png'],
            ],
        ];

        foreach ($quizzes as $q) {
            $q['created_at'] = $now;
            $q['updated_at'] = $now;
            $q['is_active'] = 1;
            $this->insert('{{%quiz}}', $q);
            $quizId = (int) $this->db->getLastInsertID();

            $questions = $questionsBySlug[$q['slug']] ?? [];
            foreach ($questions as $qi => $question) {
                $this->insert('{{%question}}', [
                    'quiz_id'  => $quizId,
                    'text'     => $question['text'],
                    'image'    => $question['image'] ?? null,
                    'position' => $qi,
                ]);
                $questionId = (int) $this->db->getLastInsertID();

                foreach ($question['options'] as $oi => $optText) {
                    $this->insert('{{%question_option}}', [
                        'question_id' => $questionId,
                        'text'        => $optText,
                        'is_correct'  => $oi === $question['correct'] ? 1 : 0,
                        'position'    => $oi,
                    ]);
                }
            }
        }

        $news = [
            ['tag' => 'Новинка', 'tag_icon' => 'fa-users', 'title' => 'Онлайн-квизы с друзьями!', 'body' => 'Теперь можно создавать комнаты, приглашать друзей по ссылке или QR-коду и соревноваться в реальном времени.', 'published_at' => $now],
            ['tag' => 'Событие', 'tag_icon' => 'fa-trophy', 'title' => 'Неделя космоса: двойные баллы', 'body' => 'До конца недели все квизы в категории «Космос» приносят двойные очки опыта.', 'published_at' => $now - 2 * 86400],
            ['tag' => 'Обновление', 'tag_icon' => 'fa-star', 'title' => 'Новые достижения и бейджи', 'body' => 'Мы добавили 12 новых достижений за прохождение квизов без ошибок и серии из пяти квизов подряд.', 'published_at' => $now - 5 * 86400],
        ];

        foreach ($news as $item) {
            $this->insert('{{%news}}', $item);
        }
    }

    public function safeDown()
    {
        $this->delete('{{%news}}');
        $this->execute('SET FOREIGN_KEY_CHECKS = 0');
        $this->truncateTable('{{%question_option}}');
        $this->truncateTable('{{%question}}');
        $this->truncateTable('{{%quiz}}');
        $this->execute('SET FOREIGN_KEY_CHECKS = 1');
    }
}
