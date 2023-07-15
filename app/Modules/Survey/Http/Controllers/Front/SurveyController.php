<?php

namespace App\Modules\Survey\Http\Controllers\Front;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Http\Controllers\Controller;
use App\Modules\Survey\DTOs\Front\UpdateSurveyAnwsersheetDTO;
use App\Modules\Survey\Entities\Survey;
use App\Modules\Survey\Entities\SurveyAnswersheet;
use App\Modules\Survey\Enums\SurveyItemType;
use App\Modules\Survey\Http\Resources\Front\SurveyAnswersheetResource;
use App\Modules\Survey\Http\Resources\Front\SurveyResource;
use App\Modules\Survey\Jobs\QuizCorrection;
use App\Modules\Survey\Jobs\SmartFormCorrection;
use App\Modules\Survey\Validators\Front\UpdateSurveyAnswersheetValidator;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SurveyController extends Controller
{


    public function index(Request $request, $slug)
    {
        $additional = [
            'answersheet' => null,
        ];
        $survey = Survey::active($slug)->firstOrFail();
        $user = $this->getUser($request);
        $surveyItemType = SurveyItemType::englishList();
        // Authentication for surveys have to authenticated.
        if ($survey->required_login && is_null($user)) {
            return redirect()->route('auth.login.form');
        }
        if (!is_null($user)) {
            $userAnswersheet = $survey->answersheets()->where('user_id', $user->id)->first();
            if (!is_null($userAnswersheet)) {
                $additional['answersheet'] = SurveyAnswersheetResource::make($userAnswersheet);
                if ($userAnswersheet->is_finished) {
                    $endAtWithDelay = Carbon::parse($userAnswersheet->ends_at)
                        ->addMinutes($survey->result_display_delay);
                    if (now()->lt($endAtWithDelay)) {
                        $endAtInPersian = verta($endAtWithDelay)->format('H:i روز d F Y');
                        return WebResponse::view('pages.survey.empty', get_defined_vars());
                    } else {
                        $candidateScores = collect($userAnswersheet->candidate_scores)->take($survey->max_recommendations);
                        /*$item = $survey->items()->get();*/
                        return WebResponse::view('pages.survey.result', compact('survey', 'candidateScores'));
                    }
                }
            }
        }
        if (!$request->ajax()) {
            return WebResponse::view('pages.survey.form', get_defined_vars());
        }
        $survey->load(['itemsSortByOrd.options', 'candidates']);

        return SurveyResource::make($survey)->additional($additional);
    }

    public function update(Request $request, $slug)
    {
        $survey = Survey::active($slug)->firstOrFail();

        $answersheetValidator = UpdateSurveyAnswersheetValidator::validateOrFail($request->all());
        $updateAnswersheetDTO = UpdateSurveyAnwsersheetDTO::fromRequest($answersheetValidator->validated());
        $answersheetItem = SurveyAnswersheet::find($answersheetValidator->get('answersheet_id'));
        $answersheetItem->update($updateAnswersheetDTO->getUpdateData());
        $data = [];
        if ($survey->is_smart_form) {
            SmartFormCorrection::dispatchSync($survey, $answersheetItem);
        } else if ($survey->is_quiz) {
            QuizCorrection::dispatchSync($survey, $answersheetItem, true);
        }

        if ($request->filled('return_candidate_score') && $request->return_candidate_score) {
            // Limit Recommendation Candidates
            $freshAnswersheetItem = SurveyAnswersheet::find($answersheetItem->id);
            $data['candidate_scores'] = collect($freshAnswersheetItem->candidate_scores)->take($survey->max_recommendations);
        }
        if ($request->filled('return_quiz_score') && $request->return_quiz_score) {
            $freshAnswersheetItem = SurveyAnswersheet::find($answersheetItem->id);
            $data['quiz_result'] = [
                'answers' => $freshAnswersheetItem->auto_correct_answers,
                'max_score' => $freshAnswersheetItem->max_score,
                'score' => $freshAnswersheetItem->score,
                'is_passed' => $freshAnswersheetItem->is_passed,
            ];
        }
        return JsonResponse::success('پرسشنامه با موفقیت ذخیره شد', $data);
    }

    public function next(Request $request, $slug)
    {
        $survey = Survey::active($slug)->firstOrFail();
        $user = $this->getUser($request);
        $answersheet = SurveyAnswersheet::firstOrNew([
            'survey_id' => $survey->id,
            'user_id' => $user?->id,
        ], [
            'last_answer_at' => now(),
            'starts_at' => now(),
            'answers' => $request->get('answers'),
            'current_page' => $request->get('current_page'),
        ]);
        if ($answersheet->exists()) {
            $answersheet->last_answer_at = now();
            $answersheet->current_page = $request->get('current_page');
            $answersheet->answers = $request->get('answers');
        }
        $answersheet->save();
        return JsonResponse::success('اطلاعات با موفقیت ذخیره شد', [
            'answersheet_id' => $answersheet->id,
        ]);
    }


    public function result(Request $request, $hash)
    {
        $answersheet = SurveyAnswersheet::whereHash($hash)->firstOrFail();
        return WebResponse::view('pages.survey.form', get_defined_vars());
    }

    public function candidate(Request $request, $id)
    {
        $answersheet = SurveyAnswersheet::findOrFail($id);
        $answersheet->selected_candidates = [$request->get('selected_candidate')];
        $answersheet->save();
        return JsonResponse::success('اطلاعات با موفقیت ذخیره شد', [
            'answersheet_id' => $answersheet->id,
        ]);
    }

    private function getUser(Request $request): ?\Illuminate\Contracts\Auth\Authenticatable
    {
        $user = null;
        if (auth()->check()) {
            $user = auth()->user();
        } else if ($request->filled('uid')) {
            $user = User::where('code', $request->get('uid'))->first();
        }
        return $user;
    }
}
