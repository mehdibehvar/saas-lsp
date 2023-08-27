<?php

namespace App\Core\General\Services\Authentication\Contracts;

use App\Core\General\Services\Authentication\Exceptions\Business\UserApplicationException;
use App\Core\General\Services\Authentication\Strategies\Authenticator;
use App\Core\General\Services\Authentication\Utilities\Response;
use App\Core\General\Services\Authentication\Validators\VerifyOtpValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response as StatusCode;

abstract class AuthBasic
{
    const UserInputCookieName = 'user-authentication-input';
    const AuthTokenCookieName = 'token';
    const UserInputExpirationTimeForCookie = 43200; // minutes = one month
    const AuthTokenCookieExpirationTime = 43200; // minutes = one month

    public static function userInputExpirationTimeForCookie()
    {
        return now()->addMinutes(self::UserInputExpirationTimeForCookie)->unix();
    }

    public static function authTokenCookieExpirationTime()
    {
        return now()->addMinutes(self::AuthTokenCookieExpirationTime)->unix();
    }

    abstract public function login(Request $request): Response;

    public function logout(): Response
    {
        Auth::user()->tokens()->delete();

        return Response::send('با موفقیت خارج شدید', StatusCode::HTTP_OK);
    }

    public function verify(Request $request): Response
    {
        $verifyOtpValidator = VerifyOtpValidator::fromRequest($request->all());
        if ($verifyOtpValidator->hasErrors() or $verifyOtpValidator->hasCustomError()) {
            return Response::send($verifyOtpValidator->errorsForApi()[0], StatusCode::HTTP_UNPROCESSABLE_ENTITY);
        }

        try {
            $authenticator = Authenticator::data($verifyOtpValidator->all());
            $authenticator->verifyOtp();

            if (is_valid_mobile($verifyOtpValidator->get('input'))) {
                $authenticator->verifyMobile();
            } else {
                $authenticator->verifyEmail();
            }

            $user = $authenticator->user();
            if ($request->has('password-reset') && $request->get('password-reset') == 1) {
                $user->allowToPasswordReset()->save();
            }
            $token = $user->createToken(config('sanctum.token_name'));
            if ($request->is('api/*')) {
                return Response::send('', StatusCode::HTTP_OK, ['token' => $token->plainTextToken]);
            }
            Auth::loginUsingId($user->id, true);
            setcookie(static::AuthTokenCookieName, $token->plainTextToken, static::authTokenCookieExpirationTime(), '/', get_cookie_domain(), App::isProduction());
        } catch (UserApplicationException $exception) {
            return Response::send($exception->getMessage(), StatusCode::HTTP_UNPROCESSABLE_ENTITY);
        }

        return Response::send('تایید شد.', StatusCode::HTTP_OK);
    }
}
