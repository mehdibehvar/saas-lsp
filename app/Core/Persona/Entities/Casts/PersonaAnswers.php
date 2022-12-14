<?php

namespace Core\Persona\Entities\Casts;

use App\Core\Persona\Exceptions\PersonaExceptions;
use Core\Persona\Entities\ValueObjects\PersonaAnswers as PersonaAnswersValueObject;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

class PersonaAnswers implements CastsAttributes
{
    public function get($model, $key, $value, $attributes): PersonaAnswersValueObject
    {
        $personaAnswers = json_decode($this->getAttribute('persona_answers'), true);

        return new PersonaAnswersValueObject(
            $personaAnswers['persona']['answers'] ?? null,
            $personaAnswers['mbti']['answers'] ?? null,
        );
    }

    /**
     * @throws \App\Core\Persona\Exceptions\PersonaExceptions
     */
    public function set($model, $key, $value, $attributes)
    {
        if (! $value instanceof PersonaAnswersValueObject) {
            throw PersonaExceptions::invalidArgument();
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
