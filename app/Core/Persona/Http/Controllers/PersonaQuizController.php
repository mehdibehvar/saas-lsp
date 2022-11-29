<?php

namespace Core\Persona\Http\Controllers;

use App\Core\User\Facades\UserService;
use Core\Persona\Entities\UserQuestion;
use Core\Persona\Utilities\PersonaUtility;
use Core\Persona\Validators\PersonaQuizValidator;
use Illuminate\Http\Request;

class PersonaQuizController
{
    public function show()
    {
        // TODO: authorize
        $questions = UserQuestion::getPersonaQuestions();

        dd($questions);
    }

    public function store(Request $request)
    {
        // TODO: authorize
        $quizValidator = PersonaQuizValidator::validateOrFail($request->all());

        $user = UserService::user();
        $user->user_answer = PersonaUtility::parseUserAnswers($quizValidator->get('answers'), $user->user_answer);
        $user->save();

        dd('اطلاعات شما با موفقیت ثبت شد.');
    }
}
