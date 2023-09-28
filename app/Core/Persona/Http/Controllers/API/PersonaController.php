<?php

namespace App\Core\Persona\Http\Controllers\API;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\Persona\Entities\Persona;
use App\Core\Persona\Http\Filters\PersonaFilter;
use Illuminate\Http\Request;

class PersonaController
{
    public function list(Request $request)
    {
        $personas = (new PersonaFilter)
            ->search($request->get('s'))
            ->status($request->get('status'))
            ->orderBy('created_at', 'desc')
            ->get();

        return JsonResponse::success('', $personas->toArray());
    }

    public function find(Request $request, Persona $persona)
    {
        return JsonResponse::success('', $persona->toArray());
    }
}
