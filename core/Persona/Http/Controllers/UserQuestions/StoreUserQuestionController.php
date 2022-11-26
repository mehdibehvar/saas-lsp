<?php

namespace Core\Persona\Http\Controllers\UserQuestions;

use Core\Persona\Entities\UserQuestion;
use Core\Persona\Utilities\UserQuestionUtility;
use Core\Persona\Validators\UserQuestionValidator;
use Illuminate\Http\Request;

class StoreUserQuestionController
{
    public function store(Request $request)
    {
        // TODO: authorize
        $questionValidator = UserQuestionValidator::fromRequest($request->all());
        if ($questionValidator->hasErrors()) {
            return $questionValidator->errors();
        }

        $question = ($id = $request->route('id')) ? new UserQuestion : UserQuestion::query()->findOrFail($id);
        $question->category = $questionValidator->get('category');
        $question->question = $questionValidator->get('question');
        $question->is_descriptive = $questionValidator->get('is_descriptive');
        $question->point = $questionValidator->get('point');
        $question->options = UserQuestionUtility::parseOptions($questionValidator->get('options'));
        $question->save();

        dd($question);
    }
}
