<?php

namespace App\Core\General\Services\Authentication\Strategies;

use App\Core\General\Services\Authentication\Contracts\AuthBasic;
use App\Core\General\Services\Authentication\Contracts\WithOtp;
use App\Core\General\Services\Authentication\Exceptions\Business\UserApplicationException;
use App\Core\General\Services\Authentication\Utilities\Response;
use App\Core\General\Services\Authentication\Validators\PasswordBased\LoginValidator;
use App\Core\General\Services\Authentication\Validators\PasswordBased\RegisterValidator;
use App\Core\General\Services\Authentication\Validators\PasswordBased\SendOtpValidator;
use App\Core\General\Services\Authentication\Validators\PasswordBased\VerifyOtpValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response as StatusCode;

class PasswordBased extends AuthBasic implements WithOtp
{
    public function login(Request $request): Response
    {
        $loginValidator = LoginValidator::fromRequest($request->all());
        if ($loginValidator->hasErrors() or $loginValidator->hasCustomError()) {
            return Response::send($loginValidator->errorsForApi()[0], StatusCode::HTTP_UNPROCESSABLE_ENTITY);
        }

        try {
            $authenticator = Authenticator::data($loginValidator->all());
            $user = $authenticator->user();
            if (!$user) {
                throw UserApplicationException::userDoesNotExist();
            }
            if (is_valid_mobile($loginValidator->get('input'))) {
                if (!$user->mobileVerified()) {
                    throw UserApplicationException::mobileIsNotVerified();
                }
            } elseif (is_valid_email($loginValidator->get('input'))) {
                if (!$user->emailVerified()) {
                    throw UserApplicationException::emailIsNotVerified();
                }
            }

            $authenticator->passwordMatches();

            $token = $user->createToken(config('sanctum.token_name'));

            if (!$request->is('api/*')) {
                Auth::loginUsingId($user->id);

                setcookie($this->authTokenCookieName, $token->plainTextToken, $this->authTokenCookieExpirationTime, '/');
            }

        } catch (UserApplicationException $exception) {
            return Response::send($exception->getMessage(), StatusCode::HTTP_UNPROCESSABLE_ENTITY);
        }

        return Response::send('شما با موفقیت لاگین شدید', StatusCode::HTTP_OK, ['token' => $token->plainTextToken]);
    }

    public function register(Request $request): Response
    {
        $registerValidator = RegisterValidator::fromRequest($request->all());
        if ($registerValidator->hasErrors() or $registerValidator->hasCustomError()) {
            return Response::send($registerValidator->errorsForApi()[0], StatusCode::HTTP_UNPROCESSABLE_ENTITY);
        }

        try {
            $authenticator = Authenticator::data($registerValidator->all());
            $user = $authenticator->user();

            if ($user and $user->otpExpired()) {
                $authenticator->sendOtpNotification($authenticator->setOtpForUser());
            } else {
                $authenticator->register()->sendOtpNotification($authenticator->setOtpForUser());
            }
        } catch (UserApplicationException $exception) {
            return Response::send($exception->getMessage(), StatusCode::HTTP_UNPROCESSABLE_ENTITY);
        }

        setcookie($this->userInputCookieName, $registerValidator->get('input'), $this->userInputExpirationTimeForCookie, '/');

        if (!$request->is('api/*')) {
            $responseData = ['backurl' => route('auth.verify-form')];
        } else {
            $responseData = [];
        }

        return Response::send('کد احراز هویت برای شما ارسال شد', StatusCode::HTTP_OK, $responseData);
    }

    public function send(Request $request): Response
    {
        $sendOtpValidator = SendOtpValidator::fromRequest($request->all());
        if ($sendOtpValidator->hasErrors() or $sendOtpValidator->hasCustomError()) {
            return Response::send($sendOtpValidator->errorsForApi()[0], StatusCode::HTTP_UNPROCESSABLE_ENTITY);
        }

        try {
            $authenticator = Authenticator::data($sendOtpValidator->all())
                ->emailMustNotBeVerified()
                ->latestOtpMustNotBeExpired();

            $authenticator->sendOtpNotification($authenticator->setOtpForUser());
        } catch (UserApplicationException $exception) {
            return Response::send($exception->getMessage(), StatusCode::HTTP_UNPROCESSABLE_ENTITY);
        }

        return Response::send('کد احراز هویت ارسال شد', StatusCode::HTTP_OK);
    }
}
