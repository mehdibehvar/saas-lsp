<?php

namespace Core\Persona\Http\Controllers;

use Core\Persona\Entities\UserQuestion;
use Core\Persona\Enums\UserQuestionCategory;
use Core\Persona\Http\Filters\UserQuestionFilter;
use Core\Persona\Utilities\UserQuestionUtility;
use Core\Persona\Validators\BulkDeleteValidator;
use Core\Persona\Validators\UserQuestionValidator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UserQuestionController
{
    public function list(Request $request)
    {
        // TODO: authorize
        $pageSize = 10;
        $questions = (new UserQuestionFilter)
            ->search($request->get('s'))
            ->category(UserQuestionCategory::PERSONA)
            ->paginate($pageSize);

        return app_view('module.core.user-question.list', compact('questions'));
    }

    public function add()
    {
        return app_view('module.core.user-question.form');
    }

    public function edit($id)
    {
        // TODO: authorize
        $question = UserQuestion::query()
            ->findOrFail($id);

        return app_view('module.core.user-question.form', compact('question'));
    }

    public function createOrUpdate(Request $request): RedirectResponse
    {
        // TODO: authorize
        $questionValidator = UserQuestionValidator::validateOrFail($request->all());

        $question = ($id = $request->route('id')) ? UserQuestion::query()->findOrFail($id): new UserQuestion;
        $question->category = $questionValidator->get('category');
        $question->question = $questionValidator->get('question');
        $question->is_descriptive = $questionValidator->get('is_descriptive') ?? 0;
        $question->point = $questionValidator->get('point');
        $question->options = UserQuestionUtility::parseOptions($questionValidator->get('options'));
        $question->save();

        return redirect()
            ->route('core.question.list')
            ->with('success', 'سوال با موفقیت ذخیره شد.');
    }

    public function delete($id): RedirectResponse
    {
        // TODO: authorize
        $question = UserQuestion::query()->findOrFail($id);
        $question->delete();

        return redirect()
            ->route('core.question.list')
            ->with('success', 'سوال با موفقیت حذف شد.');
    }
}
