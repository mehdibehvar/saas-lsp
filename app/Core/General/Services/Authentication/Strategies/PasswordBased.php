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
        if ($loginValidator->hasErrors() or $loginValidator->hasCustomError()) {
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
            $token = $authenticator->login();
            setcookie('token', $token, (time() + (3600 * 24)), '/');
        } catch (UserApplicationException $exception) {
            return Response::send($exception->getMessage(), StatusCode::HTTP_UNPROCESSABLE_ENTITY);
        }

        return Response::send('شما با موفقیت لاگین شدید', StatusCode::HTTP_OK, ['token' => $token]);
    }

    public function register(Request $request): Response
    {
        $registerValidator = RegisterValidator::fromRequest($request->all());
        if ($registerValidator->hasErrors() or $registerValidator->hasCustomError()) {
            return Response::send($registerValidator->errors()[0], StatusCode::HTTP_UNPROCESSABLE_ENTITY, []);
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

        setcookie('user_mobile_email', $registerValidator->get('mobile_email'), time() + (3600 * 2), '/');

        return Response::send('کد احراز هویت برای شما ارسال شد', StatusCode::HTTP_OK, ['backurl' => route('auth.verify-form')]);
    }

    public function send(Request $request): Response
    {
        $sendOtpValidator = SendOtpValidator::fromRequest($request->all());
        if ($sendOtpValidator->hasErrors()) {
            return Response::send($sendOtpValidator->errors()[0], StatusCode::HTTP_UNPROCESSABLE_ENTITY);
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
        $otp = sprintf("%s%s%s%s%s%s",
            $request->get('otp_6'),
            $request->get('otp_5'),
            $request->get('otp_4'),
            $request->get('otp_3'),
            $request->get('otp_2'),
            $request->get('otp_1'),
        );

        $request->request->add(['otp' => $otp]);

        $verifyOtpValidator = VerifyOtpValidator::fromRequest($request->all());
        if ($verifyOtpValidator->hasErrors()) {
            return Response::send($verifyOtpValidator->errorsForApi()[0], StatusCode::HTTP_UNPROCESSABLE_ENTITY);
        }

        try {
            $authenticator = Authenticator::validatedData($verifyOtpValidator->all());

            if (is_valid_mobile($verifyOtpValidator->get('mobile_email'))) {
                $authenticator->verifyMobile();
            } else {
                $authenticator->verifyEmail();
            }

            $token = $authenticator->login();
            setcookie('token', $token, (time() + (3600 * 24)), '/');
            if (isset($_COOKIE['user_mobile_email'])) {
                unset($_COOKIE['user_mobile_email']);
            }
        } catch (UserApplicationException $exception) {
            return Response::send($exception->getMessage(), StatusCode::HTTP_UNPROCESSABLE_ENTITY);
        }

        return Response::send('در حال ورود ...', StatusCode::HTTP_OK, ['token' => $token]);
    }
}
