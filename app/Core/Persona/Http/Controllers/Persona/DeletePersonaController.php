<?php

namespace Core\Persona\Http\Controllers\Persona;

use Core\Persona\Entities\Persona;
use Core\Persona\Validators\BulkDeleteValidator;
use Exception;
use Illuminate\Http\Request;

class DeletePersonaController
{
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
