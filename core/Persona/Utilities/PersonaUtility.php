<?php

namespace Core\Persona\Utilities;

use Core\Persona\Entities\UserQuestion;
use Modules\User\Entities\ValueObjects\UserAnswers as UserAnswersValueObject;
use Core\Persona\Entities\ValueObjects\PersonaAnswers as PersonaAnswersValueObject;

class PersonaUtility
{
    // [AnswersShape(['questionId' => "array|string", 'questionId' => [1,2], 'questionId' => "descriptive text"])]
    public static function parsePersonaAnswers(array $answers, PersonaAnswersValueObject $personaAnswers = null): PersonaAnswersValueObject
    {
        if (! $personaAnswers) {
            $personaAnswers = PersonaAnswersValueObject::getEmptyObject();
        }
        $questions = UserQuestion::getPersonaQuestions();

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

    // [AnswersShape(['questionId' => "array|string", 'questionId' => [1,2], 'questionId' => "descriptive text"])]
    public static function parseUserAnswers(array $answers, UserAnswersValueObject $userAnswers = null): UserAnswersValueObject
    {
        if (! $userAnswers) {
            $userAnswers = UserAnswersValueObject::getEmptyObject();
        }
        $questions = UserQuestion::getPersonaQuestions();

        foreach ($answers as $questionId => $answer) {
            $question = $questions->where('id', '=', $questionId)->first();
            if (! $question) {
                continue;
            }

            ++$userAnswers->personaAnsweredCount;
            --$userAnswers->personaRemainedCount;
            if ($question->isDescriptive()) {
                $userAnswers->personaAnswers[$questionId]["text"] = $answer;
                continue;
            }

            $userAnswers->personaAnswers[$questionId]["options"] = $answer;
        }
        $userAnswers->personaUpdatedAt = now()->format('Y-m-d h:i:s');

        return $userAnswers;
    }
}
