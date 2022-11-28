<?php

namespace Core\Shortlinks\Http\Controllers;

use Core\Persona\Http\Filters\PersonaFilter;
use Core\Shortlinks\Entities\Shortlink;
use Illuminate\Http\Request;

class ShortlinksController
{
    public function list(Request $request)
    {
        $pageSize = 10;
        $personas = (new PersonaFilter)
            ->search($request->get('s'))
            ->paginate($pageSize);

        dd($personas);
    }

    public function editForm($id)
    {
        $shortlink = Shortlink::query()->findOrFail($id);

        dd($shortlink);
    }
}
