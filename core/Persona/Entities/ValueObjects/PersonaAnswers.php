<?php

namespace Core\Persona\Entities\ValueObjects;

class PersonaAnswers
{
    public function __construct(
        public array $personaAnswers,
        public array $personaMatchPercent,
        public array $mbtiAnswers,
        public array $mbtiMatchPercent
    ) {
    }

    public static function getEmptyObject(): self
    {
        return new self([], [], [], []);
    }
}
