<?php

namespace Core\Persona\Http\Controllers\UserQuestions;

use Core\Persona\Entities\UserQuestion;
use Core\Persona\Entities\UserQuestionRepo;
use Core\Persona\Validators\UserQuestionValidator;
use Core\User\UserService;
use Illuminate\Http\Request;

class CreateUserQuestionController
{
    public function __construct(private UserService $userService)
    {
    }

    public function store(Request $request)
    {
        // TODO: authorize
        $questionValidator = UserQuestionValidator::fromRequest($request->all());
        if ($questionValidator->hasErrors()) {
            return $questionValidator->errors();
        }
        $user = $this->userService->user();
        $data = $questionValidator->only(['category', 'question', 'options', 'point', 'is_descriptive']);
        $question = new UserQuestion;
        $question = UserQuestionRepo::store($question, $data, $user->id);
        if (! $question) {
            dd('مشکلی رخ داده است، لطفا دوباره تلاش کنید.');
        }

        dd($question);
    }
}
