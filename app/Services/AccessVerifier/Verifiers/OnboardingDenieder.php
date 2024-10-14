<?php

declare (strict_types=1);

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
use App\Core\User\Entities\User;
use App\Core\User\Services\Auth\AuthSetting;
use App\Core\User\Services\Auth\Types\AuthSettingDTO;
use App\Services\AccessVerifier\Contracts\BaseVerifier;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OnboardingDenieder extends BaseVerifier
{
    public function __construct(
        private readonly ?string $guard = null
    ) {
    }

    public function verify(Request $request): AccessResponse
    {
        if (
            $request->route()->getName() == 'me.profile' ||
            $request->route()->getName() == 'onboarding'
        ) {
            return $this->next($request);
        }

        $user    = Auth::user();
        $setting = AuthSetting::getInstance()->settings;
        foreach ($setting->registrationFields as $field) {
            $name = $field->name;
            if ($field->configs->require && is_null($user->$name)) {
                return AccessResponse::deny(
                    'برای استفاده از خدمات سایت باید اطلاعات خود را تکمیل کنید...',
                    'onboarding'
                );
            }
        }

        if ($this->needsMobileVerification($setting->verificationFields, $user)) {
            return AccessResponse::deny(
                'موبایل خود را تایید کنید.',
                'verification.fields.form'
            );
        }

        if ($this->needsEmailVerification($setting->verificationFields, $user)) {
            return AccessResponse::deny(
                'موبایل خود را تایید کنید.',
                'verification.fields.form'
            );
        }

        return $this->next($request);
    }

    public function needsMobileVerification(array $verificationFields, User $user): bool
    {
        return \in_array('mobile', $verificationFields, true)
            && ! $user->mobile_verified;
    }

    public function needsEmailVerification(array $verificationFields, User $user): bool
    {
        return \in_array('email', $verificationFields, true)
            && ! $user->email_verified;
    }
}
