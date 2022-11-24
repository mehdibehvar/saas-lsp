<?php

namespace Core\Persona\Http\Controllers\Persona;

use Core\Persona\Entities\Persona;
use Core\Persona\Entities\PersonaRepo;
use Core\Persona\Utilities\PersonaUtility;
use Core\Persona\Validators\PersonaValidator;
use Core\User\UserService;
use Illuminate\Http\Request;

class CreatePersonaController
{
    public function __construct(private UserService $userService)
    {
    }

    public function store(Request $request)
    {
        // TODO: authorize
        $personaValidator = PersonaValidator::fromRequest($request->all());
        if ($personaValidator->hasErrors()) {
            return $personaValidator->errors();
        }
        $user = $this->userService->user();
        $data = $personaValidator->only(['name', 'description', 'is_active', 'image', 'answers']);
        $persona = new Persona;
        $persona = PersonaRepo::store($persona, $data, $user->id);
        if (! $persona) {
            dd('مشکلی رخ داده است، لطفا دوباره تلاش کنید.');
        }

        dd($persona);
    }
}
