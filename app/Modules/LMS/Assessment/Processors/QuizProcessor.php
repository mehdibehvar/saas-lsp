<?php

namespace App\Modules\LMS\Assessment\Processors;

use App\Modules\LMS\Assessment\Entities\Quiz\AnswerSheet;
use App\Modules\LMS\Assessment\Entities\Quiz\Question;
use App\Modules\LMS\Assessment\Enums\QuizAnswerSheetStatus;
use App\Modules\LMS\Assessment\Enums\QuizDifficultyLevel;
use App\Modules\LMS\Product\Enums\ProductItemType;
use Illuminate\Support\Carbon;

class QuizProcessor
{
    public function notAnsweredQuestionsIDs(AnswerSheet $answerSheet, Question $currentQuestion, $questions): array
    {
        $questionsIDs = $questions->pluck('id')->toArray();
        $answeredQuestionIDs = [];
        foreach ($answerSheet->answers as $answered) {
            $answeredQuestionIDs[] = $answered->getQuestionId();
        }

        if ($answeredQuestionIDs == $questionsIDs) {
            return $answeredQuestionIDs;
        }
        return array_values(array_diff($questionsIDs, $answeredQuestionIDs));
    }

    public function calculateQuizTime($quiz, $answerSheet, $questions, $user): \Illuminate\Support\Carbon
    {
        if (!$answerSheet) {
            $terminatedAtData = $this->calculateTerminatedAt($quiz, $questions);
            $terminatedAt = $terminatedAtData['terminatedAt'];
            if (in_array($quiz->parent->type->get_value(), [ProductItemType::Assessment->value, ProductItemType::Contest->value])) {
                $createdAnswerSheet = AnswerSheet::new($quiz, $user, $terminatedAtData['terminatedAt'], $terminatedAtData['maxXp']);
                $createdAnswerSheet->save();
            } else {
                $createdAnswerSheet = AnswerSheet::new($quiz, $user, $terminatedAtData['terminatedAt'], $terminatedAtData['maxXp']);
                $createdAnswerSheet->save();
            }
        } else {
            if ($answerSheet->status->get_value() == 'FAILED') {
                $terminatedAt = $this->calculateTerminatedAt($quiz, $questions)['terminatedAt'];
                $answerSheet->answers = '';
                $answerSheet->terminated_at = $terminatedAt;
                $answerSheet->status = QuizAnswerSheetStatus::Pending;
                $answerSheet->save();
            } else {
                $terminatedAt = $answerSheet->terminated_at;
            }
        }
        return $terminatedAt;
    }

    public function prepareAnswersForResult(AnswerSheet $answerSheet, $questions): array
    {
        $answers = [];
        $counter = 1;
        foreach ($answerSheet->answers as $answered) {
            $currentQuestion = $questions->find($answered->getQuestionId());
            $answers[$counter] = [
                'xp' => QuizDifficultyLevel::from(strtoupper($currentQuestion->difficulty_level))->mark(),
                'question' => $currentQuestion->question,
                'correct' => $answered->isCorrect(),
            ];
            $counter++;
        }

        return $answers;
    }

    public function markNotAnsweredQuestions(AnswerSheet $answerSheet, Question $currentQuestion, $questions)
    {
        $notAnsweredQuestionIDs = $this->notAnsweredQuestionsIDs($answerSheet, $currentQuestion, $questions);

        foreach ($notAnsweredQuestionIDs as $notAnsweredQuestionID) {
            $question = $questions->find($notAnsweredQuestionID);
            $answerSheet->answer($question->id, [], QuizDifficultyLevel::from(strtoupper($question->difficulty_level))->mark());
        }
        $answerSheet->save();
    }

    public function getTotalXPs($questions): int
    {
        $xps = 0;
        foreach ($questions as $question) {
            $xps += QuizDifficultyLevel::from(strtoupper($question->difficulty_level))->mark();
        }

        return $xps;
    }

    private function calculateTerminatedAt($quiz, $questions): array
    {
        $totalQuizTime = 0;
        $maxXp = 0;
        if ($quiz->parent->type->get_value() == ProductItemType::Assessment->value
            or $quiz->parent->type->get_value() == ProductItemType::Contest->value) {
            foreach ($questions as $question) {
                $difficultyLevel = QuizDifficultyLevel::from(strtoupper($question->difficulty_level));
                $totalQuizTime += $difficultyLevel->answerSeconds();
                $maxXp += $difficultyLevel->mark();
            }
        } else {
            $questions->each(function ($question) use (&$totalQuizTime, &$maxXp) {
                $difficultyLevel = QuizDifficultyLevel::from(strtoupper($question->difficulty_level));
                $totalQuizTime += $difficultyLevel->answerSeconds();
                $maxXp += $difficultyLevel->mark();
            });
        }

        $terminatedAt = Carbon::now()->addSeconds($totalQuizTime);

        return [
            'terminatedAt' => $terminatedAt,
            'maxXp' => $maxXp,
        ];
    }
}
