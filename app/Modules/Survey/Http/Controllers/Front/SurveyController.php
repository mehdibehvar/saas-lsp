<?php

namespace App\Modules\Survey\Http\Controllers\Front;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Http\Controllers\Controller;
use App\Modules\Survey\DTOs\Front\CreateSurveyAnwsersheetDTO;
use App\Modules\Survey\Entities\Survey;
use App\Modules\Survey\Entities\SurveyAnswersheet;
use App\Modules\Survey\Enums\SurveyItemType;
use App\Modules\Survey\Enums\SurveyStatus;
use App\Modules\Survey\Http\Resources\Front\SurveyResource;
use App\Modules\Survey\Validators\Front\CreateSurveyAnswersheetValidator;
use Illuminate\Http\Request;

class SurveyController extends Controller
{
    public function index(Request $request, $slug)
    {
        $survey = Survey::active($slug)->firstOrFail();
        if (!$request->ajax()) {
            $surveyItemType = SurveyItemType::englishList();
            return front_view('pages.survey.form', get_defined_vars());
        }
        $survey->load('itemsSortByOrd.options');
        return SurveyResource::make($survey);
    }

    public function create(Request $request, $slug)
    {
        $survey = Survey::active($slug)->firstOrFail();

        $answerSheetValidator = CreateSurveyAnswersheetValidator::validateOrFail($request->all());
        $createAnswersheetDTO = CreateSurveyAnwsersheetDTO::fromRequest($answerSheetValidator->validated());

        $surveyAnwsersheetItem = new SurveyAnswersheet($createAnswersheetDTO->getCreationData());
        $survey->answersheets()->save($surveyAnwsersheetItem);


        return JsonResponse::success('پرسشنامه با موفقیت ذخیره شد', []);
    }
}
