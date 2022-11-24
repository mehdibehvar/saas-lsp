<?php

namespace Core\Persona\Http\Controllers\UserQuestions;

use Core\Persona\Entities\Persona;
use Core\Persona\Entities\UserQuestion;
use Core\Persona\Entities\UserQuestionRepo;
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
        $user = $this->userService->user();
        $data = $questionValidator->only(['category', 'question', 'options', 'point', 'is_descriptive']);
        $question = UserQuestionRepo::store($question, $data, $user->id);
        if (! $question) {
            dd('مشکلی رخ داده است، لطفا دوباره تلاش کنید.');
        }

        dd($question);
    }
}
