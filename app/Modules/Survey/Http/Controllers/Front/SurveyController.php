<?php

namespace App\Modules\Survey\Http\Controllers\Front;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\User\Entities\User;
use App\Http\Controllers\Controller;
use App\Modules\Survey\DTOs\Front\CreateSurveyAnwsersheetDTO;
use App\Modules\Survey\DTOs\Front\UpdateSurveyAnwsersheetDTO;
use App\Modules\Survey\Entities\Survey;
use App\Modules\Survey\Entities\SurveyAnswersheet;
use App\Modules\Survey\Enums\SurveyItemType;
use App\Modules\Survey\Enums\SurveyStatus;
use App\Modules\Survey\Enums\SurveyType;
use App\Modules\Survey\Http\Resources\Front\SurveyResource;
use App\Modules\Survey\Jobs\QuizCorrection;
use App\Modules\Survey\Jobs\SmartFormCorrection;
use App\Modules\Survey\Validators\Front\CreateSurveyAnswersheetValidator;
use App\Modules\Survey\Validators\Front\UpdateSurveyAnswersheetValidator;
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

    public function update(Request $request, $slug)
    {
        $survey = Survey::active($slug)->firstOrFail();

        $answersheetValidator = UpdateSurveyAnswersheetValidator::validateOrFail($request->all());
        $updateAnswersheetDTO = UpdateSurveyAnwsersheetDTO::fromRequest($answersheetValidator->validated());
        $answersheetItem = SurveyAnswersheet::find($answersheetValidator->get('answersheet_id'));
        $answersheetItem->update($updateAnswersheetDTO->getUpdateData());

        if ($survey->is_smart_form) {
            SmartFormCorrection::dispatch($survey, $answersheetItem);
        } else if ($survey->is_quiz) {
            QuizCorrection::dispatch($survey, $answersheetItem);
        }
        return JsonResponse::success('پرسشنامه با موفقیت ذخیره شد', []);
    }

    public function next(Request $request, $slug)
    {
        $survey = Survey::active($slug)->firstOrFail();
        //$user = auth()->user();
        $user = User::first();
        $answersheet = SurveyAnswersheet::firstOrNew([
            'survey_id' => $survey->id,
            'user_id' => $user->id,
        ], [
            'last_answer_at' => now(),
            'starts_at' => now(),
            'answers' => [],
        ]);
        if ($answersheet->exists()) {
            $answersheet->last_answer_at = now();
        }
        $answersheet->save();
        return JsonResponse::success('اطلاعات با موفقیت ذخیره شد', [
            'answersheet_id' => $answersheet->id,
        ]);
    }
}
