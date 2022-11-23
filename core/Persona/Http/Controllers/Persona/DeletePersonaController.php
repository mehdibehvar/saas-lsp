<?php

namespace Core\Persona\Http\Controllers\Persona;

use Core\Persona\Entities\Persona;
use Core\Persona\Validators\BulkDeletePersonaValidator;
use Exception;
use Illuminate\Http\Request;

class DeletePersonaController
{
    public function delete($id)
    {
        // TODO: authorize
        $persona = Persona::query()->findOrFail($id);

        try {
            $persona->delete();
        } catch (Exception $e) {
            dd('مشکلی رخ داده است لطفا دوباره تلاش کنید.');
        }

        dd('پرسونا مورد نظر حذف شد.');
    }

    public function bulkDelete(Request $request)
    {
        // TODO: authorize
        $ids = $request->get('ids');
        $personaValidator = BulkDeletePersonaValidator::fromRequest($request->all());
        if ($personaValidator->hasErrors()) {
            return $personaValidator->errors();
        }

        try {
            Persona::query()
                ->whereIn('id', $ids)
                ->delete();
        } catch (Exception $e) {
            dd('مشکلی رخ داده است لطفا دوباره تلاش کنید.');
        }

        dd('پرسونا های مورد نظر حذف شدند.');
    }
}
