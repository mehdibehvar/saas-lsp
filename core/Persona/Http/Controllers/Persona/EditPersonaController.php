<?php

namespace Core\Persona\Http\Controllers\Persona;

use Core\Persona\Entities\Persona;
use Core\Persona\Entities\PersonaRepo;
use Core\Persona\Validators\PersonaValidator;
use Core\User\UserService;
use Illuminate\Http\Request;

class EditPersonaController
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
        $personaValidator = PersonaValidator::fromRequest($request->all());
        if ($personaValidator->hasErrors()) {
            return $personaValidator->errors();
        }
        $persona = Persona::query()->findOrFail($id);
        $user = $this->userService->user();
        $data = $personaValidator->only(['name', 'description', 'is_active', 'image', 'answers']);
        $persona = PersonaRepo::store($persona, $data, $user->id);
        if (! $persona) {
            dd('مشکلی رخ داده است، لطفا دوباره تلاش کنید.');
        }

        dd($persona);
    }
}
