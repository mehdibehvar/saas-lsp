<?php

declare(strict_types = 1);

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

namespace App\Services\AccessVerifier\Verifiers;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Services\AccessVerifier\Contracts\BaseVerifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UnverifiedMobileDenieder extends BaseVerifier
{
    public function __construct(
        private readonly ?string $guard = null
    ) {
    }

    public function verify(Request $request): AccessResponse
    {
        $user = Auth::user();
        if (\in_array('mobile', get_verification_fields(), true) && !$user->mobile_verified) {
            return AccessResponse::deny(
                'موبایل خود را تایید کنید.',
                'verification.fields.form'
            );
        }

        return $this->next($request);
    }
}
