<?php

namespace Core\Shortlinks\Http\Controllers;

use Core\Shortlinks\Entities\Shortlink;
use Core\Shortlinks\Validator\ShortlinkValidator;
use Illuminate\Http\Request;

class EditShortlinksController
{
    public function update($id, Request $request)
    {
        $shortlinkValidator = ShortlinkValidator::validateOrFail($request->all());
        $shortlink = Shortlink::query()->findOrFail($id);

        $data = $shortlinkValidator->only(['alias', 'domain', 'password', 'description']);
        $shortlink = Shortlink::edit($shortlink, $shortlinkValidator->get('url'), $data);

        dd($shortlink);
    }
}
