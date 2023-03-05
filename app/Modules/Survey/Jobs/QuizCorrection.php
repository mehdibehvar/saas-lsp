<?php

namespace App\Modules\Survey\Jobs;

use App\Modules\Survey\Entities\Survey;
use App\Modules\Survey\Entities\SurveyAnswersheet;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class QuizCorrection implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Survey $survey, public SurveyAnswersheet $answersheet)
    {
    }


}
