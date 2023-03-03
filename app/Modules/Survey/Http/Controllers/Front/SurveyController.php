<?php

namespace App\Modules\Survey\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Modules\Survey\Entities\Survey;
use App\Modules\Survey\Enums\SurveyItemType;
use App\Modules\Survey\Enums\SurveyStatus;
use App\Modules\Survey\Http\Resources\Front\SurveyResource;
use Illuminate\Http\Request;

class SurveyController extends Controller
{
    public function index(Request $request, $slug)
    {
        $survey = Survey::whereSlug($slug)
            ->whereStatus(SurveyStatus::Published->value)
            ->where('starts_at', '<=', now())
            ->where('ends_at', '>=', now())
            ->firstOrFail();
        if (!$request->ajax()) {
            $surveyItemType = SurveyItemType::englishList();
            return front_view('pages.survey.form', get_defined_vars());
        }
        $survey->load('itemsSortByOrd.options');
        return SurveyResource::make($survey);
    }
}
