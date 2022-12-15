<?php

namespace Core\Persona\Http\Controllers;

use App\Core\User\Facades\UserService;
use App\Services\ResponseFactory\WebResponse;
use Core\Attachment\Entities\Attachment;
use Core\Persona\Entities\Persona;
use Core\Persona\Entities\UserQuestion;
use Core\Persona\Enums\UserQuestionCategory;
use Core\Persona\Http\Filters\PersonaFilter;
use Core\Persona\Utilities\PersonaUtility;
use Core\Persona\Validators\PersonaQuizValidator;
use Core\Persona\Validators\PersonaValidator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PersonaController
{
    public function list(Request $request)
    {
        // TODO: authorize
        $pageSize = 10;
        $personas = (new PersonaFilter)
            ->search($request->get('searchKeyword'))
            ->status($request->get('status'))
            ->paginate($pageSize);
        $countPersonaQuestions = UserQuestion::query()
            ->where('category', UserQuestionCategory::PERSONA)
            ->count();

        return WebResponse::appView(
            'module.core.persona.list',
            compact('personas', 'countPersonaQuestions')
        );
    }

    public function add()
    {
        return WebResponse::appView('module.core.persona.form');
    }

    public function edit($id)
    {
        // TODO: authorize
        $persona = Persona::query()->findOrFail($id);

        return WebResponse::appView('module.core.persona.form', compact('persona'));
    }

    public function createOrUpdate(Request $request): RedirectResponse
    {
        //$user = User::query()->find(1);
        //Auth::login($user);

        // TODO: authorize
        $personaValidator = PersonaValidator::validateOrFail($request->all());
        $user = UserService::user();

        $persona = ($id = $request->route('id')) ? Persona::query()->findOrFail($id) : new Persona;
        $persona->name = $personaValidator->get('name');
        $persona->description = $personaValidator->get('description');
        $persona->is_active = $personaValidator->get('is_active') ? 1 : 0;
        $image = Attachment::new($personaValidator->get('image'), $persona->name, $user->id);
        if ($image) {
            $persona->image = $image->url ?? null;
        }
        // [AnswersShape(['int' => "array|string", '21' => [1,2], '34' => "descriptive text"])]
        //$persona->persona_answers = PersonaUtility::parsePersonaAnswers($personaValidator->get('answer'));

        $persona->save();
        $image && $persona->attachments()->sync($image);

        return WebResponse::redirectSuccess('core.persona.list', 'پرسونا با موفقیت ذخیره شد.');
    }

    public function showQuiz()
    {
        // TODO: authorize
        $questions = UserQuestion::getPersonaQuestions();

        dd($questions);
    }

    public function storeQuiz(Request $request)
    {
        // TODO: authorize
        $quizValidator = PersonaQuizValidator::validateOrFail($request->all());

        $user = UserService::user();
        $user->user_answer = PersonaUtility::parseUserAnswers($quizValidator->get('answers'), $user->user_answer);
        $user->save();

        dd('اطلاعات شما با موفقیت ثبت شد.');
    }

    public function delete($id): RedirectResponse
    {
        // TODO: authorize
        $persona = Persona::query()->findOrFail($id);
        $persona->delete();

        return WebResponse::redirectSuccess('core.persona.list', 'پرسونا با موفقیت حذف شد.');
    }
}
