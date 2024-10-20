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

use App\Core\User\Entities\ValueObjects\UserAnswers as UserAnswersValueObject;
use App\Exceptions\LSPInvalidData;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

final class UserAnswers implements CastsAttributes
{
    public function get($model, $key, $value, $attributes): UserAnswersValueObject
    {
        $personaAnswers = json_decode($model->getAttribute('persona_answers'), true);

        return new UserAnswersValueObject(
            $personaAnswers['persona']['answers']        ?? [],
            $personaAnswers['persona']['updated_at']     ?? '',
            $personaAnswers['persona']['answered_count'] ?? 0,
            $personaAnswers['persona']['remained_count'] ?? [],
            $personaAnswers['mbti']['answers']           ?? [],
            $personaAnswers['mbti']['updated_at']        ?? '',
            $personaAnswers['mbti']['answered_count']    ?? 0,
            $personaAnswers['mbti']['remained_count']    ?? [],
        );
    }

    public function set($model, $key, $value, $attributes)
    {
        if (!$value instanceof UserAnswersValueObject) {
            throw new LSPInvalidData('The given value is not an Address instance.');
        }

        return json_encode([
            'persona' => [
                'answers'        => $value->personaAnswers,
                'updated_at'     => $value->personaUpdatedAt,
                'answered_count' => $value->personaAnsweredCount,
                'remained_count' => $value->personaRemainedCount,
            ],
            'mbti' => [
                'answers'        => $value->mbtiAnswers,
                'updated_at'     => $value->mbtiUpdatedAt,
                'answered_count' => $value->mbtiAnsweredCount,
                'remained_count' => $value->mbtiRemainedCount,
            ],
        ], JSON_UNESCAPED_UNICODE);
    }
}
