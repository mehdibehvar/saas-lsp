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
        $pageSize = $request->get('paginate_per_page') ?? config('pagination.default_per_page');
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

    public function edit(UserQuestion $userQuestion)
    {
        return WebResponse::appView(
            'module.core.user-question.form',
            ['question' => $userQuestion]
        );
    }

    public function createOrUpdate(Request $request, UserQuestion $userQuestion): RedirectResponse
    {
        $questionValidator = UserQuestionValidator::validateOrFail($request->all());

        //$question = $request->route('userQuestion') ?: new UserQuestion;
        $userQuestion->category = $questionValidator->get('category');
        $userQuestion->question = $questionValidator->get('question');
        $userQuestion->is_descriptive = $questionValidator->get('is_descriptive') ?? 0;
        $userQuestion->point = $questionValidator->get('point');
        $userQuestion->options = ! $userQuestion->is_descriptive
            ? UserQuestionUtility::parseOptions($questionValidator->get('options')) : null;
        $userQuestion->save();

        return WebResponse::redirectSuccess(
            'core.question.list',
            'سوال با موفقیت ذخیره شد.'
        );
    }

    public function delete(UserQuestion $userQuestion): RedirectResponse
    {
        $userQuestion->delete();

        return WebResponse::redirectSuccess(
            'core.question.list',
            'سوال با موفقیت حذف شد.'
        );
    }
}
