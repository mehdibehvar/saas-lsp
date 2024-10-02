<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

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
        return new self(
            [],
            '',
            0,
            0,
            [],
            '',
            0,
            0
        );
    }
}
