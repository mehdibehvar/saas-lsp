<?php

namespace App\Core\General\Services\Authentication\Contracts;

use App\Core\General\Services\Authentication\Exceptions\Business\UserApplicationException;
use App\Core\General\Services\Authentication\Strategies\Authenticator;
use App\Core\General\Services\Authentication\Utilities\Response;
use App\Core\General\Services\Authentication\Validators\PasswordBased\VerifyOtpValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response as StatusCode;

abstract class AuthBasic
{
    const UserInputCookieName = 'user-authentication-input';
    const AuthTokenCookieName = 'token';
    const UserInputExpirationTimeForCookie = 7200; // Two minute
    const AuthTokenCookieExpirationTime = 604800; // One week

    public static function userInputExpirationTimeForCookie()
    {
        return time() + static::UserInputExpirationTimeForCookie;
    }

    public static function authTokenCookieExpirationTime()
    {
        return time() + static::AuthTokenCookieExpirationTime;
    }

    abstract public function login(Request $request): Response;

    public function logout(): Response
    {
        Auth::user()->tokens()->delete();

        return Response::send('با موفقیت خارج شدید', StatusCode::HTTP_OK);
    }

    public function verify(Request $request): Response
    {
        if ($request->has('otp_1')) {
            $otp = sprintf("%s%s%s%s%s%s",
                $request->get('otp_6'),
                $request->get('otp_5'),
                $request->get('otp_4'),
                $request->get('otp_3'),
                $request->get('otp_2'),
                $request->get('otp_1'),
            );

            $request->request->add(['otp' => $otp]);
        }

        $verifyOtpValidator = VerifyOtpValidator::validateOrFail($request->all());

        try {
            $authenticator = Authenticator::data($verifyOtpValidator->all());

            $authenticator->verifyOtp();

            if (is_valid_mobile($verifyOtpValidator->get('input'))) {
                $authenticator->verifyMobile();
            } else {
                $authenticator->verifyEmail();
            }

            $user = $authenticator->user();
            if ($request->has('password-reset')) {
                $user->allowToPasswordReset()->save();
            }
            $token = $user->createToken(config('sanctum.token_name'));
            if ($request->is('api/*')) {
                return Response::send('', StatusCode::HTTP_OK, ['token' => $token->plainTextToken]);
            }
            Auth::loginUsingId($user->id);
            setcookie(static::AuthTokenCookieName, $token->plainTextToken, static::authTokenCookieExpirationTime(), '/', ($domain = get_cookie_domain()), (bool) $domain);
        } catch (UserApplicationException $exception) {
            return Response::send($exception->getMessage(), StatusCode::HTTP_UNPROCESSABLE_ENTITY);
        }

        return Response::send('در حال ورود ...', StatusCode::HTTP_OK);
    }
}
