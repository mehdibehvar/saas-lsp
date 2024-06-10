<?php

namespace App\Core\User\Entities\ValueObjects;

// TODO: fix UserAnswers to persona question
class UserAnswers
{
    public function __construct(
        public array $personaAnswers,
        public string $personaUpdatedAt,
        public int $personaAnsweredCount,
        public int $personaRemainedCount,
        public array $mbtiAnswers,
        public string $mbtiUpdatedAt,
        public int $mbtiAnsweredCount,
        public int $mbtiRemainedCount,
    ) {
    }

    public static function getEmptyObject(): self
    {
        $countPersonaQuestion = UserQuestion::getCountPersonaQuestions();
        $countMbtiQuestion = UserQuestion::getCountMbtiQuestions();

        return new self(
            [],
            '',
            0,
            $countPersonaQuestion,
            [],
            '',
            0,
            $countMbtiQuestion
        );
    }
}
