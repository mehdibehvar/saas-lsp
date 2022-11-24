<?php

namespace Modules\User\Entities\Casts;

use Core\Persona\Entities\UserQuestion;
use Modules\User\Entities\ValueObjects\UserAnswers as UserAnswersValueObject;
use http\Exception\InvalidArgumentException;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

final class UserAnswers implements CastsAttributes
{
    public function get($model, $key, $value, $attributes): UserAnswersValueObject
    {
        $persona_answers = json_decode($model->getAttribute('persona_answers'), true);

        return new UserAnswersValueObject(
            $persona_answers['persona']['answers'] ?? [],
            $persona_answers['persona']['updated_at'] ?? now()->format('Y-m-d h:i:s'),
            $persona_answers['persona']['matched_at'] ?? '',
            $persona_answers['persona']['answered_count'] ?? 0,
            $persona_answers['persona']['remained_count'] ?? UserQuestion::getCountPersonaQuestions(),

            $persona_answers['mbti']['answers'] ?? [],
            $persona_answers['mbti']['updated_at'] ?? '',
            $persona_answers['mbti']['matched_at'] ?? '',
            $persona_answers['mbti']['answered_count'] ?? 0,
            $persona_answers['mbti']['remained_count'] ?? UserQuestion::getCountMbtiQuestions(),
        );
    }

    public function set($model, $key, $value, $attributes)
    {
        if (! $value instanceof UserAnswersValueObject) {
            throw new InvalidArgumentException('The given value is not an Address instance.');
        }

        return json_encode([
                               'persona' => [
                                   'answers' => $value->personaAnswers,
                                   'updated_at' => $value->personaUpdatedAt,
                                   'matched_at' => $value->personaMatchPercent,
                                   'answered_count' => $value->personaAnsweredCount,
                                   'remained_count' => $value->personaRemainedCount,
                               ],
                               'mbti' => [
                                   'answers' => $value->mbtiAnswers,
                                   'updated_at' => $value->mbtiUpdatedAt,
                                   'matched_at' => $value->mbtiMatchPercent,
                                   'answered_count' => $value->mbtiAnsweredCount,
                                   'remained_count' => $value->mbtiRemainedCount,
                               ],
                           ], JSON_UNESCAPED_UNICODE);
    }
}
