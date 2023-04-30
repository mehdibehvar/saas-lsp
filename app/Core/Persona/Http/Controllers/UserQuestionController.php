<?php

namespace App\Core\Persona\Http\Controllers;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Persona\Entities\UserQuestion;
use App\Core\Persona\Enums\UserQuestionCategory;
use App\Core\Persona\Http\Filters\UserQuestionFilter;
use App\Core\Persona\Utilities\UserQuestionUtility;
use App\Core\Persona\Validators\UserQuestionValidator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UserQuestionController
{
    public function list(Request $request)
    {
        $pageSize = $request->get('p') ?? config('pagination.default_per_page');
        $questions = (new UserQuestionFilter)
            ->search($request->get('s'))
            ->category(UserQuestionCategory::PERSONA)
            ->paginate($pageSize);

        return WebResponse::appView('modules.core.user-question.list', compact('questions'));
    }

    public function add()
    {
        return WebResponse::appView('modules.core.user-question.form');
    }

    public function edit(UserQuestion $userQuestion)
    {
        return WebResponse::appView(
            'modules.core.user-question.form',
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
