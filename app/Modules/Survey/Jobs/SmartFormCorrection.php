<?php

namespace App\Modules\Survey\Jobs;

use App\Modules\Survey\Entities\Survey;
use App\Modules\Survey\Entities\SurveyAnswersheet;
use App\Modules\Survey\Entities\SurveyItem;
use App\Modules\Survey\Entities\SurveyOption;
use App\Modules\Survey\Enums\SurveyItemType;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Bus\Queueable;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SmartFormCorrection implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Survey $survey, public SurveyAnswersheet $answersheet)
    {
    }

    public function handle()
    {
        $candidates = $this->survey->candidates()->get();
        $answers = $this->answersheet->answers;
        // Get Just Items with Candidates (DropdownList , MultipleChoice)
        $filteredAnswers = collect($answers)->filter(function ($value) {
            return $value['type'] == SurveyItemType::DropdownList->value ||
                $value['type'] == SurveyItemType::MultipleChoice->value;
        });
        // Preparing candidate objects for save
        $filteredCandidates = $candidates->map(function ($candidate) {
            return [
                'id' => $candidate->id,
                'title' => $candidate->title,
                'content' => $candidate->content,
                'custom_voices' => $candidate->custom_voices,
                'score' => 0,
                'is_recommend' => false,
            ];
        });

        // Calculating the candidate value of the selected options and adding it to the corresponding object
        $filteredAnswers->each(function ($answer) use ($filteredCandidates) {
            if (strlen($answer['value']) > 0) {
                $option = SurveyOption::find($answer['value']);
                $optionCandidateValues = collect($option->candidates_values);
                foreach ($optionCandidateValues as $optionCandidateValue) {
                    $filteredCandidates->transform(function ($c) use ($optionCandidateValue) {
                        if ($c['id'] == $optionCandidateValue['id']) {
                            $c['score'] += (int)$optionCandidateValue['value'];
                        }
                        return $c;
                    });
                }
            }
        });

        $maxRecommendations = $this->survey->max_recommendations;
        // Sort and set recommendations
        $sortCandidatesWithRecommends = $filteredCandidates->sortByDesc('score')->values()->map(function ($candidate, $key) use ($maxRecommendations) {
            if ($key < $maxRecommendations) {
                $candidate['is_recommend'] = true;
            }
            return $candidate;
        })->toArray();

        // Update candidate scores
        $this->answersheet->update([
            'candidate_scores' => $sortCandidatesWithRecommends,
        ]);
    }


}
