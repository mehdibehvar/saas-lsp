<?php

namespace Core\Persona\Http\Controllers\Persona;

use Core\Persona\Http\Filters\PersonaFilter;
use Illuminate\Http\Request;

class PersonasController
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
}
