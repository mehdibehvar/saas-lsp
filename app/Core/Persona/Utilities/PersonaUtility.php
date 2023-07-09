<?php

namespace App\Core\Persona\Utilities;

use App\Core\Persona\Entities\UserQuestion;
use App\Core\Quiz\Entities\Quiz;
use App\Core\User\Entities\User;
use App\Core\User\Entities\ValueObjects\UserAnswers as UserAnswersValueObject;
use App\Core\Persona\Entities\ValueObjects\PersonaAnswers as PersonaAnswersValueObject;

class PersonaUtility
{
    public static function getPersonaQuestions()
    {
        /* @var Quiz $quiz */
        $quiz = Quiz::query()->where('entity_type', '=', 'core_personas')->first();

        return $quiz->questions;
    }

    // [AnswersShape(['questionId' => "array|string", 'questionId' => [1,2], 'questionId' => "descriptive text"])]
    public static function parsePersonaAnswers(array $answers, PersonaAnswersValueObject $personaAnswers = null): PersonaAnswersValueObject
    {
        if (!$personaAnswers) {
            $personaAnswers = PersonaAnswersValueObject::getEmptyObject();
        }
        $questions = self::getPersonaQuestions();

        foreach ($answers as $questionId => $answer) {
            $question = $questions->where('id', '=', $questionId)->first();
            if (!$question) {
                continue;
            }

            if ($question->is_descriptive) {
                $personaAnswers->personaAnswers[$questionId]["text"] = $answer;
                continue;
            }

            $personaAnswers->personaAnswers[$questionId]["options"] = [$answer];
        }

        return $personaAnswers;
    }

    // [AnswersShape(['questionId' => "array|string", 'questionId' => [1,2], 'questionId' => "descriptive text"])]
    public static function parseUserAnswers(array $answers, UserAnswersValueObject $userAnswers = null): UserAnswersValueObject
    {
        if (!$userAnswers) {
            $userAnswers = UserAnswersValueObject::getEmptyObject();
        }
        $questions = self::getPersonaQuestions();

        foreach ($answers as $questionId => $answer) {
            $question = $questions->where('id', '=', $questionId)->first();
            if (!$question) {
                continue;
            }

            ++$userAnswers->personaAnsweredCount;
            --$userAnswers->personaRemainedCount;
            if ($question->is_descriptive) {
                $userAnswers->personaAnswers[$questionId]["text"] = $answer;
                continue;
            }

            $userAnswers->personaAnswers[$questionId]["options"] = $answer;
        }
        $userAnswers->personaUpdatedAt = now()->format('Y-m-d h:i:s');

        return $userAnswers;
    }

    public static function calculateMatchPercent(array $userAnswers, array $personaAnswers): int
    {
        $countUserAnswer = count($userAnswers);
        $countMatchAnswer = 0;
        foreach ($userAnswers as $questionId => $answer) {
            if (isset($answer['options']) && $answer['options'] == $personaAnswers[$questionId]['options']) {
                ++$countMatchAnswer;
            }
        }

        return $countMatchAnswer == 0 ? 0 : ($countMatchAnswer * 100) / $countUserAnswer;
    }

    public static function updatePersonaMatch(User $user, int $matchPercent, int $personaId)
    {
        $user->persona_match->personaMatch[$personaId] = $matchPercent;
        $user->persona_match->personaMatchedAt = now()->format('Y-m-d h:i:s');
        $user->save();
    }
}
