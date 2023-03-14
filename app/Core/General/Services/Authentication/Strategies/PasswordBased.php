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
use Symfony\Component\HttpFoundation\Response as StatusCode;

class PasswordBased extends AuthBasic implements WithOtp
{
    public function login(Request $request): Response
    {
        $loginValidator = LoginValidator::fromRequest($request->all());
        if ($loginValidator->hasErrors()) {
            return Response::send($loginValidator->errorsForApi()[0], StatusCode::HTTP_UNPROCESSABLE_ENTITY);
        }

        try {
            $authenticator = Authenticator::validatedData($loginValidator->all());

            if (!$authenticator->findUser()) {
                throw UserApplicationException::userDoesNotExist();
            }
            if (is_valid_mobile($loginValidator->get('mobile_email'))) {
                if (!$authenticator->checkMobileVerified()) {
                    throw UserApplicationException::mobileIsNotVerified();
                }
            } elseif (is_valid_email($loginValidator->get('mobile_email'))) {
                if (!$authenticator->checkEmailVerified()) {
                    throw UserApplicationException::emailIsNotVerified();
                }
            }

            $authenticator->passwordMatches();
            setcookie('token', $authenticator->login(), (time() + (3600 * 24)), '/');
        } catch (UserApplicationException $exception) {
            return Response::send($exception->getMessage(), StatusCode::HTTP_UNPROCESSABLE_ENTITY);
        }

        return Response::send('شما با موفقیت لاگین شدید', StatusCode::HTTP_OK);
    }

    public function register(Request $request): Response
    {
        $registerValidator = RegisterValidator::fromRequest($request->all());
        if ($registerValidator->hasErrors()) {
            return Response::send($registerValidator->errorsForApi()[0], StatusCode::HTTP_UNPROCESSABLE_ENTITY);
        }

        try {
            $authenticator = Authenticator::validatedData($registerValidator->all());
            $user = $authenticator->findUser();

            if ($user and $user->otpExpired()) {
                $authenticator->sendOtpNotification($authenticator->setOtpForUserEntity());
            } else {
                $authenticator->register()->sendOtpNotification($authenticator->setOtpForUserEntity());
            }
        } catch (UserApplicationException $exception) {
            return Response::send($exception->getMessage(), StatusCode::HTTP_UNPROCESSABLE_ENTITY);
        }

        return Response::send('کد احراز هویت برای شما ارسال شد', StatusCode::HTTP_OK, []);
    }

    public function send(Request $request): Response
    {
        $sendOtpValidator = SendOtpValidator::fromRequest($request->all());
        if ($sendOtpValidator->hasErrors()) {
            return Response::send($sendOtpValidator->errorsForApi()[0], StatusCode::HTTP_UNPROCESSABLE_ENTITY);
        }

        try {
            $authenticator = Authenticator::validatedData($sendOtpValidator->all())
                ->emailMustNotBeVerified()
                ->latestOtpMustNotBeExpired();

            $authenticator->sendOtpNotification($authenticator->setOtpForUserEntity());
        } catch (UserApplicationException $exception) {
            return Response::send($exception->getMessage(), StatusCode::HTTP_UNPROCESSABLE_ENTITY);
        }

        return Response::send('کد احراز هویت ارسال شد', StatusCode::HTTP_OK);
    }

    public function verify(Request $request): Response
    {
        $verifyOtpValidator = VerifyOtpValidator::fromRequest($request->all());
        if ($verifyOtpValidator->hasErrors()) {
            return Response::send($verifyOtpValidator->errorsForApi()[0], StatusCode::HTTP_UNPROCESSABLE_ENTITY);
        }

        try {
            Authenticator::validatedData($verifyOtpValidator->all())->verifyOtp()->verifyEmail()->login();
        } catch (UserApplicationException $exception) {
            return Response::send($exception->getMessage(), StatusCode::HTTP_UNPROCESSABLE_ENTITY);
        }

        return Response::send('', StatusCode::HTTP_OK, []);
    }
}
