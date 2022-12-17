<?php

namespace Core\Persona\Http\Controllers;

use App\Services\ResponseFactory\WebResponse;
use Core\Persona\Entities\UserQuestion;
use Core\Persona\Enums\UserQuestionCategory;
use Core\Persona\Http\Filters\UserQuestionFilter;
use Core\Persona\Utilities\UserQuestionUtility;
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

        return WebResponse::appView('module.core.user-question.list', compact('questions'));
    }

    public function add()
    {
        return WebResponse::appView('module.core.user-question.form');
    }

    public function edit($id)
    {
        // TODO: authorize
        $question = UserQuestion::query()
            ->findOrFail($id);

        return WebResponse::appView(
            'module.core.user-question.form',
            compact('question')
        );
    }

    public function createOrUpdate(Request $request): RedirectResponse
    {
        // TODO: authorize
        $questionValidator = UserQuestionValidator::validateOrFail($request->all());

        $question = ($id = $request->route('id')) ? UserQuestion::query()->findOrFail($id) : new UserQuestion;
        $question->category = $questionValidator->get('category');
        $question->question = $questionValidator->get('question');
        $question->is_descriptive = $questionValidator->get('is_descriptive') ?? 0;
        $question->is_active = $questionValidator->get('is_active') ?? 0;
        $question->point = $questionValidator->get('point');
        $question->options = ! $question->is_descriptive
            ? UserQuestionUtility::parseOptions($questionValidator->get('options')) : null;
        $question->save();

        return WebResponse::redirectSuccess(
            'core.question.list',
            'سوال با موفقیت ذخیره شد.'
        );
    }

    public function delete($id): RedirectResponse
    {
        // TODO: authorize
        $question = UserQuestion::query()->findOrFail($id);
        $question->delete();

        return WebResponse::redirectSuccess(
            'core.question.list',
            'سوال با موفقیت حذف شد.'
        );
    }
}
