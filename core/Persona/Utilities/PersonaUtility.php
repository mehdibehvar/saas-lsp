<?php

namespace Core\Persona\Utilities;

use Core\Persona\Entities\UserQuestion;
use Modules\User\Entities\ValueObjects\UserAnswers as PersonaAnswersValueObject;
use Core\Persona\Entities\ValueObjects\PersonaAnswers as UserAnswersValueObject;

class PersonaUtility
{
    // [AnswersShape(['questionId' => "array|string", 'questionId' => [1,2], 'questionId' => "descriptive text"])]
    public static function parsePersonaAnswers(array $answers, PersonaAnswersValueObject $personaAnswers = null): PersonaAnswersValueObject
    {
        if (! $personaAnswers) {
            $personaAnswers = PersonaAnswersValueObject::getEmptyObject();
        }
        self::parseAnswers($answers, $personaAnswers);

        return $personaAnswers;
    }

    // [AnswersShape(['questionId' => "array|string", 'questionId' => [1,2], 'questionId' => "descriptive text"])]
    public static function parseUserAnswers(array $answers, UserAnswersValueObject $userAnswers = null): UserAnswersValueObject
    {

        if (! $userAnswers) {
            $userAnswers = UserAnswersValueObject::getEmptyObject();
        }
        self::parseAnswers($answers, $userAnswers);

        return $userAnswers;
    }

    private static function parseAnswers(array $answers, PersonaAnswersValueObject|UserAnswersValueObject $object): void
    {
        $questions = UserQuestion::getPersonaQuestions();

        foreach ($answers as $questionId => $answer) {
            $question = $questions->where('id', '=', $questionId)->first();
            if (! $question) {
                continue;
            }

            if ($question->isDescriptive()) {
                $object->personaAnswers[$questionId]["text"] = $answer;
                continue;
            }

            $object->personaAnswers[$questionId]["options"] = $answer;
        }
    }
}
