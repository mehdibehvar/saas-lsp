<?php

namespace Core\Persona\Http\Controllers\Persona;

use Core\Persona\Entities\Persona;
use Illuminate\Http\Request;

class EditPersonaController
{
    public function editForm(Request $request, $id)
    {
        // TODO: authorize
        $persona = Persona::query()->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        // TODO: authorize
        $persona = Persona::query()->findOrFail($id);
    }
}
