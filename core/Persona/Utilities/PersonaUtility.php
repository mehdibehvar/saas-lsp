<?php

namespace Core\Persona\Utilities;

use Core\Persona\Entities\UserQuestion;
use Core\Persona\Entities\ValueObjects\PersonaAnswers as PersonaAnswersValueObject;

class PersonaUtility
{
    // [AnswersShape(['questionId' => "array|string", 'questionId' => [1,2], 'questionId' => "descriptive text"])]
    public static function parsePersonaAnswers(array $answers, PersonaAnswersValueObject $personaAnswers = null): PersonaAnswersValueObject
    {
        $questions = UserQuestion::getPersonaQuestions();

        if (! $personaAnswers) {
            $personaAnswers = PersonaAnswersValueObject::getEmptyObject();
        }

        foreach ($answers as $questionId => $answer) {
            $question = $questions->where('id', '=', $questionId)->first();
            if (! $question) {
                continue;
            }

            if ($question->isDescriptive()) {
                $personaAnswers->personaAnswers[$questionId]["text"] = $answer;
                continue;
            }

            $personaAnswers->personaAnswers[$questionId]["options"] = $answer;
        }

        return $personaAnswers;
    }

}
