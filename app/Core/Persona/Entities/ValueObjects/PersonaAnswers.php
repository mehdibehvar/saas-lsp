<?php

namespace App\Core\Persona\Entities\ValueObjects;

class PersonaAnswers
{
    public function __construct(
        public array $personaAnswers,
        public array $mbtiAnswers,
    ) {
    }

    public static function getEmptyObject(): self
    {
        return new self([], []);
    }
}
