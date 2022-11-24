<?php

namespace Core\Persona\Entities\Casts;

use Modules\User\Entities\ValueObjects\UserAnswers as PersonaAnswersValueObject;
use http\Exception\InvalidArgumentException;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

class PersonaAnswers implements CastsAttributes
{
    public function get($model, $key, $value, $attributes): PersonaAnswersValueObject
    {
        $persona_answers = json_decode($this->getAttribute('persona_answers'), true);

        return new PersonaAnswersValueObject(
            $persona_answers['persona']['answers'] ?? null,
            $persona_answers['mbti']['answers'] ?? null,
        );
    }

    public function set($model, $key, $value, $attributes)
    {
        if (! $value instanceof PersonaAnswersValueObject) {
            throw new InvalidArgumentException('The given value is not an Address instance.');
        }

        return json_encode([
                               'persona' => [
                                   'answers' => $value->personaAnswers,
                               ],
                               'mbti' => [
                                   'answers' => $value->mbtiAnswers,
                               ],
                           ], JSON_UNESCAPED_UNICODE);
    }
}
