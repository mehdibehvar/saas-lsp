<?php

namespace Core\Persona\Http\Controllers\Persona;

use Core\Persona\Entities\Persona;
use Exception;

class DeletePersonaController
{
    public function delete($id)
    {
        // TODO: authorize
        $persona = Persona::query()->findOrFail($id);

        try {
            $persona->delete();
        }catch (Exception $e){
            dd('مشکلی رخ داده است لطفا دوباره تلاش کنید.');
        }

        dd('پرسونا مورد نظر حذف شد.');
    }

    public function multipleDelete()
    {
        // TODO: authorize
    }
}
