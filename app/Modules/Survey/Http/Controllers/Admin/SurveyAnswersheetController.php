<?php

namespace App\Modules\Survey\Http\Controllers\Admin;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\Survey\Entities\SurveyAnswersheet;
use App\Modules\Survey\Http\Filters\AnswersheetFilter;
use App\Modules\Survey\Jobs\QuizCorrection;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class SurveyAnswersheetController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function list(Request $request)
    {
        $answersheets = (new AnswersheetFilter)
            ->select(['*'])
            ->search($request->get('s'))
            ->bySurveyId($request->get('si'))
            ->with(['user', 'survey'])
            ->latest()
            ->paginate();
        return WebResponse::appView('modules.survey.answers.list', get_defined_vars());
    }


    public function edit(SurveyAnswersheet $answersheet)
    {

    }

    public function update(Request $request, $id)
    {
        $answersheet = SurveyAnswersheet::findOrFail($id);
        $itemsScore = $request->get('items');
        $answers = $answersheet->answers;
        $updatedAnswers = collect($answers)->transform(function ($answer) use ($itemsScore) {
            if (array_key_exists($answer['id'], $itemsScore)) {
                $answer['corrective_score'] = $itemsScore[$answer['id']];
            }
            return $answer;
        });
        $answersheet->answers = $updatedAnswers->toArray();
        $answersheet->notes = $request->get('notes');
        $answersheet->save();
        QuizCorrection::dispatchSync($answersheet->survey, $answersheet, true);
        return WebResponse::redirectBack(301);
    }

    public function show($id)
    {
        $answersheet = SurveyAnswersheet::findOrFail($id);
        $answersheet->load(['user', 'survey.items']);
        return WebResponse::appView('modules.survey.answers.answer-sheet', get_defined_vars());
    }


    public function delete(SurveyAnswersheet $answersheet)
    {
        $answersheet->delete();

        return WebResponse::redirectSuccess('survey.list', 'پاسخنامه با موفقیت حذف شد.');
    }

}
