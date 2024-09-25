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

namespace App\Core\User\Services\Auth;

use App\Core\Authentication\Enums\TemporaryCodeTypes;
use App\Core\General\Utilities\StringUtility;
use App\Core\User\Services\Auth\Types\AuthException;
use App\Core\User\Services\Auth\Types\AuthType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\PersonalAccessToken;

class AuthUtilities
{
    public static function keyType(string $key): string
    {
        if (is_valid_email($key)) {
            return TemporaryCodeTypes::Email->value;
        }

        if (is_valid_mobile(StringUtility::transformMobile($key))) {
            return TemporaryCodeTypes::Mobile->value;
        }

        return is_valid_national_code($key) ? 'national_code' : 'username';
    }

    /**
     * @throws AuthException
     */
    public static function authTypeFromRequest(?string $authType): ?AuthType
    {
        if (null === $authType) {
            return null;
        }

        return match ($authType) {
            AuthType::OTP->value      => AuthType::OTP,
            AuthType::Password->value => AuthType::Password,
            default                   => throw new AuthException("Invalid auth type: {$authType}")
        };
    }

    public static function authWithCookie(Request $request): void
    {
        if (Auth::check()) {
            return;
        }

        $token = PersonalAccessToken::findToken(
            $request->cookie('token')
        );

        $user = $token?->tokenable;
        if (null === $user) {
            return;
        }

        Auth::login($user);
    }
}
