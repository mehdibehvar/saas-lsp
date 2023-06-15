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
    protected string $userInputCookieName = 'user-authentication-input';
    protected int $userInputExpirationTimeForCookie;
    protected string $authTokenCookieName = 'token';
    protected int $authTokenCookieExpirationTime;

    public function __construct()
    {
        $this->userInputExpirationTimeForCookie = time() + (3600 * 2);
        $this->authTokenCookieExpirationTime = time() + ((((60 * 60) * 24) * 7) * 1); // one week
    }

    abstract public function login(Request $request): Response;

    abstract public function register(Request $request): Response;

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
                $user->allowToPasswordReset();
                $user->save();
            }
            if ($request->is('api/*')) {
                $token = $user->createToken(config('sanctum.token_name'));

                return Response::send('', StatusCode::HTTP_OK, ['token' => $token->plainTextToken]);
            }

            Auth::loginUsingId($user->id);
            $token = $user->createToken(config('sanctum.token_name'));
            setcookie($this->authTokenCookieName, $token->plainTextToken, $this->authTokenCookieExpirationTime, '/');

        } catch (UserApplicationException $exception) {
            return Response::send($exception->getMessage(), StatusCode::HTTP_UNPROCESSABLE_ENTITY);
        }

        return Response::send('در حال ورود ...', StatusCode::HTTP_OK);
    }
}
