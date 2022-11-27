<?php

namespace Core\Shortlinks\Http\Controllers;

use Core\Shortlinks\Entities\Shortlink;
use Core\Shortlinks\Validator\ShortlinkValidator;
use Illuminate\Http\Request;

class CreateShortlinkController
{
    public function __construct(private UserService $userService)
    {
    }

    public function store(Request $request)
    {
        $shortlinkValidator = ShortlinkValidator::validateOrFail($request->all());
        $user = $this->userService->user();

        $data = $shortlinkValidator->only(['alias', 'domain', 'password', 'description']);
        $shortlink = Shortlink::new($shortlinkValidator->get('url'), $user->id, $data);

        dd($shortlink);
    }
}
