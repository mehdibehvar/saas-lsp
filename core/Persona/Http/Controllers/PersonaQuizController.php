<?php

namespace Core\Persona\Http\Controllers;

use Core\Persona\Entities\UserQuestion;
use Core\Persona\Events\UserParticipatedInPersonaQuiz;
use Core\Persona\Utilities\PersonaUtility;
use Core\Persona\Validators\PersonaQuizValidator;
use Core\User\UserService;
use Illuminate\Http\Request;

class PersonaQuizController
{
    public function __construct(private UserService $userService)
    {
    }

    public function show()
    {
        // TODO: authorize
        $questions = UserQuestion::getPersonaQuestions();

        dd($questions);
    }

    public function store(Request $request)
    {
        // TODO: authorize
        $quizValidator = PersonaQuizValidator::fromRequest($request->all());
        if ($quizValidator->hasErrors()) {
            return $quizValidator->errors();
        }
        $user = $this->userService->user();

        try {
            $user->user_answer = PersonaUtility::parseUserAnswers($quizValidator->get('answers'), $user->user_answer);
            $user->save();
        } catch (\Exception $e) {
            dd('مشکلی رخ داده است، لطفا دوباره تلاش کنید.');
        }

        event(new UserParticipatedInPersonaQuiz($user));

        dd('اطلاعات شما با موفقیت ثبت شد.');
    }
}
