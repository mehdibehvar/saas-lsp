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

namespace App\Core\User\Http\Requests\Web;

use App\Core\User\Services\Auth\AuthSetting;
use App\Core\User\Services\Auth\Validators\OnboardingRequest;
use App\Core\User\Services\Auth\Validators\UniqueKeyUniqueRule;
use App\Http\Requests\BaseRequest;

class UpdateUserInfoRequest extends OnboardingRequest
{

    public function rules(): array
    {
        return array_merge(['birth_date' => [
            'nullable', 'date'
        ]], $this->getOtherRules());
    }
}
