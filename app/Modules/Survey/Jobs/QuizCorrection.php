<?php

namespace App\Modules\Survey\Jobs;

use App\Modules\Survey\Entities\Survey;
use App\Modules\Survey\Entities\SurveyAnswersheet;
use App\Modules\Survey\Entities\SurveyOption;
use App\Modules\Survey\Enums\SurveyAnswersheetType;
use App\Modules\Survey\Enums\SurveyItemType;
use App\Modules\Survey\Enums\SurveyStatus;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class QuizCorrection implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Survey $survey, public SurveyAnswersheet $answersheet, public bool $correctionMode = false)
    {
    }


    public function handle()
    {
        $answers = collect($this->answersheet->answers);
        $score = 0;
        $maxScore = 0;
        $filteredAnswers = $answers->transform(function ($answer) use (&$score, &$maxScore) {
            if ($answer['type'] == SurveyItemType::DropdownList->value ||
                $answer['type'] == SurveyItemType::MultipleChoice->value) {
                if (strlen($answer['value']) > 0) {
                    $option = SurveyOption::find($answer['value']);
                    if ($option->is_correct) {
                        $score += (int)$answer['score'];
                        $answer['is_correct'] = true;
                        $answer['correct_option_id'] = $option['id'];
                    } else {
                        $answer['is_correct'] = false;
                        $correctOption = SurveyOption::whereSurveyItemId($option->survey_item_id)->whereIsCorrect(true)->first();
                        $answer['correct_option_id'] = is_null($correctOption) ? null : $correctOption->id;
                    }
                }
            } else {
                if (strlen($answer['value']) > 0) {
                    if (isset($answer['corrective_score'])){
                        $score += $answer['corrective_score'];
                    }
                }
            }
            $maxScore += (int)$answer['score'];
            return $answer;
        });

        $updatedData = [
            'score' => $score,
            'answers' => $filteredAnswers->toArray(),
            'max_score' => $maxScore,
        ];

        if ($this->correctionMode) {
            $checkPassQuiz = $this->checkPassQuiz($this->survey, $score, $maxScore);
            $updatedData['is_passed'] = $checkPassQuiz;
            $updatedData['status'] = $checkPassQuiz ? SurveyAnswersheetType::QuizPassed->value : SurveyAnswersheetType::QuizFailed->value;
        }

        $this->answersheet->update($updatedData);
    }

    private function checkPassQuiz(Survey $survey, int $score, int $maxScore): bool
    {
        $quizSuccessPercent = (int)$survey->quiz_success_percent;
        return (($score / $maxScore) * 100) >= $quizSuccessPercent;
    }

}
