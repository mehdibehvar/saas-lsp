<?php

namespace Core\Persona\Http\Controllers;

use App\Core\User\Facades\UserService;
use App\Services\ResponseFactory\JsonResponse;
use App\Services\ResponseFactory\WebResponse;
use Core\Attachment\Entities\Attachment;
use Core\Persona\Entities\Persona;
use Core\Persona\Entities\UserQuestion;
use Core\Persona\Http\Filters\AttachmentFilter;
use Core\Persona\Http\Filters\PersonaFilter;
use Core\Persona\Utilities\PersonaUtility;
use Core\Persona\Validators\PersonaQuizValidator;
use Core\Persona\Validators\PersonaValidator;
use Core\User\Entities\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PersonaController
{
    public function list(Request $request)
    {
        $pageSize = $request->get('p') ?? config('pagination.default_per_page');
        $personas = (new PersonaFilter)
            ->search($request->get('s'))
            ->status($request->get('status'))
            ->paginate($pageSize);

        return WebResponse::appView(
            'module.core.persona.list',
            compact('personas')
        );
    }

    public function add()
    {
        return WebResponse::appView('module.core.persona.form');
    }

    public function edit(Persona $persona)
    {
        return WebResponse::appView('module.core.persona.form', compact('persona'));
    }

    // TODO: remove default id for guest user. ($user->id ?? 1 => $user->id)
    public function createOrUpdate(Request $request, Persona $persona)
    {
        $personaValidator = PersonaValidator::validateOrFail($request->all());

        //$persona = $request->route('persona') ?: new Persona;
        $persona->name = $personaValidator->get('name');
        $persona->description = $personaValidator->get('description');
        $persona->is_active = $personaValidator->get('is_active') ? 1 : 0;
        $persona->save();

        $fileData = json_decode($personaValidator->get('image'), true);
        $image = Attachment::createOrUpdate($fileData, $persona->name);
        if ($image) {
            $persona->image = $image->url ?? null;
            $persona->save();

            $persona->attachments()->delete();
            $persona->attachments()->sync($image);
        }

        return JsonResponse::success('پرسونا با موفقیت ذخیره شد.');
    }

    public function delete(Persona $persona): RedirectResponse
    {
        $persona->delete();

        return WebResponse::redirectSuccess('core.persona.list', 'پرسونا با موفقیت حذف شد.');
    }

    public function showQuiz(Persona $persona)
    {
        // TODO: authorize
        $questions = UserQuestion::getPersonaQuestions();
        $answers = $persona->persona_answers->personaAnswers;

        return WebResponse::appView('module.core.persona.quiz', compact('questions', 'persona', 'answers'));
    }

    public function storeQuiz(Request $request, Persona $persona): RedirectResponse
    {
        // TODO: authorize
        $quizValidator = PersonaQuizValidator::validateOrFail($request->all());

        // [AnswersShape(['int' => "array|string", '21' => [1,2], '34' => "descriptive text"])]
        $persona->persona_answers = PersonaUtility::parsePersonaAnswers($quizValidator->get('answers'));
        $persona->save();

        return WebResponse::redirectSuccess('core.persona.list', 'اطلاعات شما با موفقیت ثبت شد.');
    }
}
