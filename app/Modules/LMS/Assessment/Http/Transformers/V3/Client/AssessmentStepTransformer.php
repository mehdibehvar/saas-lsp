<?php

namespace App\Modules\LMS\Assessment\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\LMS\Assessment\Entities\AssessmentStep;
use App\Modules\LMS\Assessment\Http\Transformers\V3\Client\AssessmentTransformer;
use App\Modules\LMS\Assessment\Http\Transformers\V3\Client\QuestionTransformer;
use App\Modules\LMS\Assessment\Http\Transformers\V3\Client\InterviewAnswerSheetTransformer;

class AssessmentStepTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'assessment',
		'quiz',
		'kata',
		'interviewAnswerSheet',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'assessment_id',
		'passed',
		'tries',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'assessment_id',
		'passed',
		'tries',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'assessment_id',
		'passed',
		'tries',
	];*/

    public function includeAssessment(AssessmentStep $assessmentStep): Item
    {
        $assessment = $assessmentStep->assessment;

        return $this->item($assessment, new AssessmentTransformer($this->request), 'assessment');
    }
    public function includeQuiz(AssessmentStep $assessmentStep): Item
    {
        $quiz = $assessmentStep->quiz;

        return $this->item($quiz, new QuestionTransformer($this->request), 'quiz');
    }
    public function includeKata(AssessmentStep $assessmentStep): Item
    {
        $kata = $assessmentStep->kata;

        return $this->item($kata, new QuestionTransformer($this->request), 'kata');
    }
    public function includeInterviewAnswerSheet(AssessmentStep $assessmentStep): Item
    {
        $interviewAnswerSheet = $assessmentStep->interviewAnswerSheet;

        return $this->item($interviewAnswerSheet, new InterviewAnswerSheetTransformer($this->request), 'interviewAnswerSheet');
    }

}
