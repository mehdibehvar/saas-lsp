<?php

namespace App\Modules\Survey\Http\Controllers\Front;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\General\Services\VideoStream\VideoStream;
use App\Core\User\Entities\User;
use App\Http\Controllers\Controller;
use App\Modules\Survey\DTOs\Front\UpdateSurveyAnwsersheetDTO;
use App\Modules\Survey\Entities\Survey;
use App\Modules\Survey\Entities\SurveyAnswersheet;
use App\Modules\Survey\Enums\SurveyItemType;
use App\Modules\Survey\Enums\SurveyType;
use App\Modules\Survey\Events\SurveyCompleted;
use App\Modules\Survey\Http\Resources\Front\SurveyAnswersheetResource;
use App\Modules\Survey\Http\Resources\Front\SurveyItemResource;
use App\Modules\Survey\Http\Resources\Front\SurveyResource;
use App\Modules\Survey\Jobs\QuizCorrection;
use App\Modules\Survey\Jobs\SmartFormCorrection;
use App\Modules\Survey\Validators\Front\UpdateSurveyAnswersheetValidator;
use Carbon\Carbon;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\Request;

class SurveyController extends Controller
{
    public VideoStream $videoStream;

    public function __construct(VideoStream $videoStream)
    {
        $this->videoStream = $videoStream;
    }

    public function test()
    {

        //dd($this->videoStream->getVideo('24efa3e0-1d11-4aee-8807-9a703675d403'));
       /* dd($this->videoStream->createVideo('e330dc01-fcf1-4e2e-ae02-693de39b08c3', 'reza', [
            'convert_mode' => 'auto',
            'video_url' => 'https://dl2.mizbanfa.net/videos/download-from-instagram-sites.mp4',
        ]));*/
        //  dd($this->videoStream->getVideos('e330dc01-fcf1-4e2e-ae02-693de39b08c3'));
        //dd($this->videoStream->createChannel('reza'));
        //dd($this->videoStream->getChannels(page: 1, perPage: 3));
    }

    public function index(Request $request, $slug)
    {
        $survey = Survey::active($slug)->firstOrFail();
        $survey->load(['itemsSortByOrd.options', 'candidates']);

        $user = $this->getUser($request);
        $surveyItemType = SurveyItemType::englishList();

        if ($survey->required_login && !auth()->check()) {
            return redirect()->route('auth.login.form');
        }

        $additional = [
            'answersheet' => null,
        ];
        if (is_null($user)) {
            return redirect()->route('auth.login.form');
        }
        $userAnswersheet = $survey->answersheets()->where('user_id', $user->id)->first();
        if (!$request->ajax()) {
            if (is_null($userAnswersheet)) {
                return WebResponse::view('pages.survey.form', get_defined_vars());
            }
            if ($survey->type === SurveyType::SmartForm->value) {
                if (!$userAnswersheet->is_finished) {
                    return WebResponse::view('pages.survey.form', get_defined_vars());
                } else {
                    $endAtWithDelay = Carbon::parse($userAnswersheet->ends_at)
                        ->addMinutes($survey->result_display_delay);
                    $lessThenNow = now()->lt($endAtWithDelay);
                    if ($survey->is_one_time_submission && $lessThenNow) {
                        $endAtInPersian = verta($endAtWithDelay)->format('H:i روز d F Y');
                        return WebResponse::view('pages.survey.empty', get_defined_vars());
                    } else if ($survey->is_one_time_submission && !$lessThenNow) {
                        $candidateScores = collect($userAnswersheet->candidate_scores)->take($survey->max_recommendations);
                        return WebResponse::view('pages.survey.result', get_defined_vars());
                    } else if (!$survey->is_one_time_submission) {
                        return WebResponse::view('pages.survey.form', get_defined_vars());
                    }
                }
            } else if ($survey->type == SurveyType::Quiz->value) {
                if (!$userAnswersheet->is_finished) {
                    return WebResponse::view('pages.survey.form', get_defined_vars());
                } else {
                    if (!$survey->is_one_time_submission) {
                        return WebResponse::view('pages.survey.form', get_defined_vars());
                    } else {
                        return WebResponse::view('pages.survey.result', get_defined_vars());
                    }
                }
            } else if ($survey->type == SurveyType::SimpleForm->value) {

            }
        } else {
            if (!is_null($userAnswersheet)) {
                $additional['answersheet'] = SurveyAnswersheetResource::make($userAnswersheet);
            }
            return SurveyResource::make($survey)->additional($additional);
        }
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
        event(new SurveyCompleted($survey, $answersheetItem->user));
        if ($request->filled('return_candidate_score') && $request->return_candidate_score) {
            // Limit Recommendation Candidates
            $freshAnswersheetItem = SurveyAnswersheet::find($answersheetItem->id);
            $data['candidate_scores'] = collect($freshAnswersheetItem->candidate_scores)->take($survey->max_recommendations);
        }
        if ($request->filled('return_quiz_score') && $request->return_quiz_score) {
            $freshAnswersheetItem = SurveyAnswersheet::find($answersheetItem->id);
            if ($survey->auto_correct) {
                $data['quiz_result'] = [
                    'answers' => $freshAnswersheetItem->auto_correct_answers,
                    'max_score' => $freshAnswersheetItem->max_score,
                    'score' => $freshAnswersheetItem->score,
                    'is_passed' => $freshAnswersheetItem->is_passed,
                    'auto_correct' => true,
                ];
            } else {
                $data['quiz_result'] = [
                    'auto_correct' => false,
                ];
            }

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

    public function result(Request $request, $slug)
    {
        $survey = Survey::whereSlug($slug)->firstOrFail();
        $user = $this->getUser($request);
        if (is_null($user)) {
            abort(403);
        }
        $answersheet = $survey->answersheets()->where('user_id', $user->id)->firstOrFail();
        $data = [];
        if ($survey->type == SurveyType::SmartForm->value) {
            $data = [
                'type' => 'smart_form',
                'answersheet_id' => $answersheet->id,
                'result' => [
                    'item' => SurveyItemResource::make($survey->items()->where('type', SurveyItemType::SelectCandidate)->first()),
                    'candidate_scores' => collect($answersheet->candidate_scores)->take($survey->max_recommendations),
                    'user_selected' => !is_null($answersheet->selected_candidates),
                    'selected_candidates' => $answersheet->selected_candidates,
                    'answersheet_id' => $answersheet->id,
                ]
            ];

        } else if ($survey->type == SurveyType::Quiz->value) {
            $data = [
                'type' => 'quiz',
                'answersheet_id' => $answersheet->id,

            ];
            if ($survey->auto_correct) {
                $data['result'] = [
                    'item' => SurveyItemResource::make($survey->items()->where('type', SurveyItemType::QuizResult)->first()),
                    'answers' => $answersheet->auto_correct_answers,
                    'max_score' => $answersheet->max_score,
                    'score' => $answersheet->score,
                    'is_passed' => $answersheet->is_passed,
                    'is_it_corrected' => true,
                    'auto_correct' => true,
                ];
            } elseif (!$survey->auto_correct && is_null($answersheet->notes)) {
                $data['result'] = [
                    'is_it_corrected' => false,
                    'auto_correct' => false,
                ];
            } else {
                $data['result'] = [
                    'item' => SurveyItemResource::make($survey->items()->where('type', SurveyItemType::QuizResult)->first()),
                    'answers' => $answersheet->real_answers,
                    'max_score' => $answersheet->max_score,
                    'score' => $answersheet->score,
                    'is_passed' => $answersheet->is_passed,
                    'is_it_corrected' => true,
                    'auto_correct' => false,
                    'notes' => $answersheet->notes,
                ];
            }
        } else {
            abort(404);
        }

        return JsonResponse::success('', $data);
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

    private function getUser(Request $request): ?Authenticatable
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
