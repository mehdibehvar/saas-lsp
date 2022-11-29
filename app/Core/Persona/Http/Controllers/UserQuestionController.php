<?php

namespace Core\Persona\Http\Controllers;

use Core\Persona\Entities\Persona;
use Core\Persona\Entities\UserQuestion;
use Core\Persona\Http\Filters\UserQuestionFilter;
use Core\Persona\Utilities\UserQuestionUtility;
use Core\Persona\Validators\BulkDeleteValidator;
use Core\Persona\Validators\UserQuestionValidator;
use Illuminate\Http\Request;

class UserQuestionController
{
    public function list(Request $request)
    {
        // TODO: authorize
        $pageSize = 10;
        $questions = (new UserQuestionFilter)
            ->search($request->get('s'))
            ->category($request->get('category'))
            ->paginate($pageSize);

        dd($questions);
    }

    public function editForm(Request $request, $id)
    {
        // TODO: authorize
        $persona = Persona::query()->findOrFail($id);

        dd($persona);
    }

    public function createOrUpdate(Request $request)
    {
        // TODO: authorize
        $questionValidator = UserQuestionValidator::validateOrFail($request->all());

        $question = ($id = $request->route('id')) ? new UserQuestion : UserQuestion::query()->findOrFail($id);
        $question->category = $questionValidator->get('category');
        $question->question = $questionValidator->get('question');
        $question->is_descriptive = $questionValidator->get('is_descriptive');
        $question->point = $questionValidator->get('point');
        $question->options = UserQuestionUtility::parseOptions($questionValidator->get('options'));
        $question->save();

        dd($question);
    }

    public function delete($id)
    {
        // TODO: authorize
        $question = UserQuestion::query()->findOrFail($id);
        $question->delete();

        dd('پرسونا مورد نظر حذف شد.');
    }

    public function bulkDelete(Request $request)
    {
        // TODO: authorize
        $bulkValidator = BulkDeleteValidator::validateOrFail($request->all());

        UserQuestion::query()
            ->whereIn('id', $bulkValidator->get('ids'))
            ->delete();

        dd('پرسونا های مورد نظر حذف شدند.');
    }
}
