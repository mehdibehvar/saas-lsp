<?php

namespace Core\Persona\Http\Controllers\Persona;

use Core\Attachment\Entities\Attachment;
use Core\Persona\Entities\Persona;
use Core\Persona\Utilities\PersonaUtility;
use Core\Persona\Validators\PersonaValidator;
use Core\User\UserService;
use Illuminate\Http\Request;

class EditPersonaController
{
    public function __construct(private UserService $userService)
    {
    }

    public function editForm($id)
    {
        // TODO: authorize
        $persona = Persona::query()->findOrFail($id);

        dd($persona);
    }

    public function update(Request $request, $id)
    {
        // TODO: authorize
        $personaValidator = PersonaValidator::fromRequest($request->all());
        if ($personaValidator->hasErrors()) {
            return $personaValidator->errors();
        }
        $user = $this->userService->user();
        $persona = Persona::query()->findOrFail($id);
        $persona->name = $personaValidator->get('name');
        $persona->description = $personaValidator->get('description');
        $persona->is_active = $personaValidator->get('is_active');

        if (($image = Attachment::new($personaValidator->get('image'), $persona->name, $user->id)->save())) {
            $persona->attachments()->sync($image);
            $persona->image = $image->url;
        }
        // [AnswersShape(['int' => "array|string", '21' => [1,2], '34' => "descriptive text"])]
        $persona->persona_answers = PersonaUtility::parsePersonaAnswers($personaValidator->get('answer'));
        $persona->save();

        dd($persona);
    }
}
