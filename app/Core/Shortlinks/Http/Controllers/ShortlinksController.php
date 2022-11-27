<?php

namespace Core\Shortlinks\Http\Controllers;

use Core\Shortlinks\Entities\Shortlink;

class ShortlinksController
{
    public function list()
    {
    }

    public function editForm($id)
    {
        $shortlink = Shortlink::query()->findOrFail($id);

        dd($shortlink);
    }
}
