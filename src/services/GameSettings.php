<?php

namespace app\services;

use app\models\Question;

final class GameSettings
{
    public const DIFFICULTIES = ['easy', 'medium', 'hard'];
    public const QUESTION_TIMES = [10, 20, 30, 60];

    /**
     * @return array{questionCount:int, questionTime:int, difficulties:string[]}
     */
    public static function normalize(array $input, int $availableQuestions): array
    {
        $defaultCount = min(10, max(1, $availableQuestions));
        $requestedCount = (int) ($input['questionCount'] ?? $input['count'] ?? $defaultCount);
        $questionCount = $availableQuestions > 0
            ? max(1, min($requestedCount, $availableQuestions))
            : 0;

        $requestedTime = (int) ($input['questionTime'] ?? $input['time'] ?? 30);
        $questionTime = in_array($requestedTime, self::QUESTION_TIMES, true) ? $requestedTime : 30;

        $requestedDifficulties = $input['difficulties'] ?? $input['difficulty'] ?? self::DIFFICULTIES;
        if (!is_array($requestedDifficulties)) {
            $requestedDifficulties = [$requestedDifficulties];
        }
        $difficulties = array_values(array_unique(array_intersect(self::DIFFICULTIES, $requestedDifficulties)));
        if (!$difficulties) {
            $difficulties = self::DIFFICULTIES;
        }

        return [
            'questionCount' => $questionCount,
            'questionTime' => $questionTime,
            'difficulties' => $difficulties,
        ];
    }

    /**
     * @param Question[] $questions
     * @param array{questionCount:int, difficulties:string[]} $settings
     * @return Question[]
     */
    public static function selectQuestions(array $questions, array $settings): array
    {
        $filtered = array_values(array_filter($questions, static function (Question $question) use ($settings): bool {
            return in_array($question->difficulty, $settings['difficulties'], true);
        }));

        if (!$filtered) {
            $filtered = array_values($questions);
        }

        shuffle($filtered);
        return array_slice($filtered, 0, $settings['questionCount']);
    }
}
