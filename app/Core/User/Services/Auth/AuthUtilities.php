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

use App\Core\General\Utilities\StringUtility;
use App\Core\User\Entities\PersonalAccessToken;
use App\Core\User\Services\Auth\Types\AuthException;
use App\Core\User\Services\Auth\Types\AuthType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

class AuthUtilities
{
    public static function keyType(string $key): string
    {
        if (is_valid_email($key)) {
            return 'email';
        }

        if (is_valid_mobile(StringUtility::transformMobile($key))) {
            return 'mobile';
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

    public static function uniqueKeyFromRequest(Request $request): string
    {
        $fields = ['unique_key', 'mobile', 'email', 'national_code', 'username'];
        foreach ($fields as $field) {
            $uniqueKey = $request->get($field);
            if (!empty($uniqueKey)) {
                return $uniqueKey;
            }
        }

        throw new \InvalidArgumentException(
            trans('user::error-messages.invalid_registration_data')
        );
    }

    public static function getBearerToken(?Request $request = null): ?string
    {
        $request ??= request();
        if (self::hasWebRoute()) {
            return $request->cookie('token');
        }

        return $request->bearerToken();
    }

    public static function hasWebRoute(): bool
    {
        $middlewares        = ['web', 'telescope'];
        $currentMiddlewares = Route::current()->gatherMiddleware();

        return !empty(array_intersect($middlewares, $currentMiddlewares));
    }
}
