<?php

namespace Core\Persona\Http\Controllers\Persona;

use Core\Attachment\Entities\Attachment;
use Core\Persona\Entities\Persona;
use Core\Persona\PersonaUtility;
use Core\Persona\Validators\PersonaValidator;
use Core\User\UserService;
use Exception;
use Illuminate\Http\Request;

class CreatePersonaController
{
    public function __construct(
        private UserService $userService
    ) {
    }

    public function store(Request $request)
    {
        // TODO: authorize
        $personaValidator = PersonaValidator::fromRequest($request->all());
        if ($personaValidator->hasErrors()) {
            return $personaValidator->errors();
        }
        $user = $this->userService->user();

        try {
            $persona = new Persona;
            $persona->name = $personaValidator->get('name');
            $persona->description = $personaValidator->get('description');
            $persona->is_active = $personaValidator->get('is_active');

            $image = Attachment::new($personaValidator->get('image'), $persona->name, $user->id);
            $persona->attachments()->sync($image);
            $persona->image = $image->url;
            // [AnswersShape(['int' => "array|string", '21' => [1,2], '34' => "descriptive text"])]
            $persona->persona_answers = PersonaUtility::parsePersonaAnswers($personaValidator->get('answers'));
            $persona->save();
        } catch (Exception $e) {
            dd('مشکلی رخ داده است، لطفا دوباره تلاش کنید.');
        }

        dd($persona);
    }
}
