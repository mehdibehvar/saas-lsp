<?php

namespace Core\Persona\Http\Controllers;

use App\Core\User\Facades\UserService;
use Core\Attachment\Entities\Attachment;
use Core\Persona\Entities\Persona;
use Core\Persona\Entities\UserQuestion;
use Core\Persona\Http\Filters\PersonaFilter;
use Core\Persona\Utilities\PersonaUtility;
use Core\Persona\Validators\BulkDeleteValidator;
use Core\Persona\Validators\PersonaQuizValidator;
use Core\Persona\Validators\PersonaValidator;
use Illuminate\Http\Request;

class PersonaController
{
    public function list(Request $request)
    {
        // TODO: authorize
        $pageSize = 10;
        $personas = (new PersonaFilter)
            ->search($request->get('s'))
            ->status($request->get('status'))
            ->paginate($pageSize);

        dump($personas);
    }

    public function editForm($id)
    {
        // TODO: authorize
        $persona = Persona::query()->findOrFail($id);

        dd($persona);
    }

    public function createOrUpdate(Request $request)
    {
        // TODO: authorize
        $personaValidator = PersonaValidator::validateOrFail($request->all());
        $user = UserService::user();

        $persona = ($id = $request->route('id')) ? new Persona : Persona::query()->findOrFail($id);
        $persona->name = $personaValidator->get('name');
        $persona->description = $personaValidator->get('description');
        $persona->is_active = $personaValidator->get('is_active');

        if (($image = Attachment::new($personaValidator->get('image'), $persona->name, $user->id))) {
            $persona->attachments()->sync($image);
            $persona->image = $image->url;
        }
        // [AnswersShape(['int' => "array|string", '21' => [1,2], '34' => "descriptive text"])]
        $persona->persona_answers = PersonaUtility::parsePersonaAnswers($personaValidator->get('answer'));
        $persona->save();

        dd($persona);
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

    public function delete($id)
    {
        // TODO: authorize
        $persona = Persona::query()->findOrFail($id);
        $persona->delete();

        dd('پرسونا مورد نظر حذف شد.');
    }

    public function bulkDelete(Request $request)
    {
        // TODO: authorize
        $personaValidator = BulkDeleteValidator::validateOrFail($request->all());

        Persona::query()
            ->whereIn('id', $personaValidator->get('ids'))
            ->delete();

        dd('پرسونا های مورد نظر حذف شدند.');
    }
}
