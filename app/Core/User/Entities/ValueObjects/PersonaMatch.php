<?php

namespace App\Core\User\Entities\ValueObjects;

class PersonaMatch
{
    public function __construct(
        public array  $personaMatch,
        public string $personaMatchedAt,

        public array  $mbtiMatch,
        public string $mbtiMatchedAt
    ) {
    }

    public static function getEmptyObject(): self
    {
        return new self(
            [],
            '',

            [],
            '',
        );
    }
}
