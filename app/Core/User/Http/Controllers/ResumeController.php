<?php

declare(strict_types=1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\User\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\Resume;
use App\Core\User\Entities\User;
use App\Core\User\Http\Requests\Web\CreateResumeRequest;
use App\Core\User\Mappers\ResumeMapper;
use App\Core\User\Services\SaveResume;

class ResumeController
{
    public function form(User $user)
    {
        $resume = Resume::findByUserId($user->id);

        return WebResponse::view(
            'modules.core.user.resume.form-add-edit',
            compact('user', 'resume')
        );
    }

    public function save(CreateResumeRequest $request, User $user, SaveResume $createResume)
    {
        $data = ResumeMapper::mapRequest($request, $user);
        $createResume->execute($data);

        return JsonResponse::success('ذخیره شد');
    }
}
