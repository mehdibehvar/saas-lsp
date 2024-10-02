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

namespace App\Core\User\Entities\Casts;

use App\Core\User\Entities\ValueObjects\PersonaMatch as PersonaMatchValueObjects;
use App\Exceptions\LSPInvalidData;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

class PersonaMatch implements CastsAttributes
{
    public function get($model, string $key, $value, array $attributes)
    {
        $personaMatch = json_decode($model->getAttribute('persona_match'), true);

        return new PersonaMatchValueObjects(
            $personaMatch['persona']['match_percent'] ?? [],
            $personaMatch['persona']['matched_at'],
            $personaMatch['mbti']['match_percent'] ?? [],
            $personaMatch['mbti']['matched_at'],
        );
    }

    public function set($model, string $key, $value, array $attributes)
    {
        if (!$value instanceof PersonaMatchValueObjects) {
            throw new LSPInvalidData('The given value is not an Address instance.');
        }

        return json_encode([
            'persona' => [
                'match_percent' => $value->personaMatch,
                'matched_at'    => $value->personaMatchedAt,
            ],
            'mbti' => [
                'match_percent' => $value->mbtiMatch,
                'matched_at'    => $value->mbtiMatchedAt,
            ],
        ], JSON_UNESCAPED_UNICODE);
    }
}
