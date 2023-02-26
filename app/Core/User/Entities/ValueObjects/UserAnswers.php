<?php

namespace App\Core\User\Entities\ValueObjects;

use App\Core\Persona\Entities\UserQuestion;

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
            $countMbtiQuestion);
    }
}
