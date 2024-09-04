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
        $mobile = StringUtility::transformMobile($key);

        return is_valid_email($key) ? TemporaryCodeTypes::Email->value :
        (
            is_valid_mobile($mobile) ? TemporaryCodeTypes::Mobile->value :
            (is_valid_national_code($key) ? 'national_code' : 'username')
        );
    }

    public static function authTypeFromRequest(Request $request): ?AuthType
    {
        if ($request->filled('auth_type')) {
            return match ($request->get('auth_type')) {
                AuthType::OTP->value      => AuthType::OTP,
                AuthType::Password->value => AuthType::Password,
                default                   => throw new AuthException('Invalid auth type: ' . $request->get('auth_type'))
            };
        }

        return null;
    }

    public static function authWithCookie(Request $request): void
    {
        if (Auth::check()) {
            return;
        }

        $token = PersonalAccessToken::findToken($request->cookie('token'));
        if (null === $token) {
            return;
        }

        $user = $token->tokenable;
        if ($user) {
            Auth::login($user);
        }
    }
}
