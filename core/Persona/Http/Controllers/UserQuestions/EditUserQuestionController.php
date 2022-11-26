<?php

namespace Core\Persona\Http\Controllers\UserQuestions;

use Core\Persona\Entities\Persona;
use Core\Persona\Entities\UserQuestion;
use Core\Persona\Utilities\UserQuestionUtility;
use Core\Persona\Validators\UserQuestionValidator;
use Core\User\UserService;
use Illuminate\Http\Request;

class EditUserQuestionController
{
    public function __construct(private UserService $userService)
    {
    }

    public function editForm(Request $request, $id)
    {
        // TODO: authorize
        $persona = Persona::query()->findOrFail($id);

        dd($persona);
    }

    public function update(Request $request, $id)
    {
        // TODO: authorize
        $questionValidator = UserQuestionValidator::fromRequest($request->all());
        if ($questionValidator->hasErrors()) {
            return $questionValidator->errors();
        }

        $question = UserQuestion::query()->findOrFail($id);
        $question->category = $questionValidator->get('category');
        $question->question = $questionValidator->get('question');
        $question->is_descriptive = $questionValidator->get('is_descriptive');
        $question->point = $questionValidator->get('point');
        $question->options = UserQuestionUtility::parseOptions($questionValidator->get('options'));
        $question->save();

        dd($question);
    }
}
