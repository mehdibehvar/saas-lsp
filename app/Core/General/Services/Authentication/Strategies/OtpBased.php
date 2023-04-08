<?php

namespace App\Core\General\Services\Authentication\Strategies;

use App\Core\General\Services\Authentication\Contracts\AuthBasic;
use App\Core\General\Services\Authentication\Contracts\WithOtp;
use App\Core\General\Services\Authentication\Exceptions\Business\UserApplicationException;
use App\Core\General\Services\Authentication\Utilities\Response;
use App\Core\General\Services\Authentication\Validators\OtpBased\LoginValidator;
use App\Core\General\Services\Authentication\Validators\OtpBased\RegisterValidator;
use App\Core\General\Services\Authentication\Validators\OtpBased\SendOtpValidator;
use App\Core\General\Services\Authentication\Validators\OtpBased\VerifyOtpValidator;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response as StatusCode;

class OtpBased extends AuthBasic implements WithOtp
{
    public function login(Request $request): Response
    {
        $loginValidator = LoginValidator::fromRequest($request->all());
        if ($loginValidator->hasErrors() or $loginValidator->hasCustomError()) {
            return Response::send($loginValidator->errorsForApi()[0], StatusCode::HTTP_UNPROCESSABLE_ENTITY);
        }

        try {
            $authenticator = Authenticator::validatedData($loginValidator->all());
            $user = $authenticator->findUser();
            if (!$user) {
                $this->register($request);
            } else {
                if ($user and !$user->otpExpired()) {
                    throw UserApplicationException::otpHasSent();
                }
            }

            $authenticator->sendOtpNotification($authenticator->setOtpForUserEntity());

            setcookie('user_mobile_email', $loginValidator->get('mobile_email'), time() + (3600 * 2), '/');
        } catch (UserApplicationException $exception) {
            return Response::send($exception->getMessage(), StatusCode::HTTP_UNPROCESSABLE_ENTITY);
        }

        return Response::send('کد احراز هویت ارسال شد', StatusCode::HTTP_OK, []);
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
            }

            $authenticator->register()->sendOtpNotification($authenticator->setOtpForUserEntity());
        } catch (UserApplicationException $exception) {
            return Response::send($exception->getMessage(), StatusCode::HTTP_UNPROCESSABLE_ENTITY);
        }

        return Response::send('کد احراز هویت ارسال شد', StatusCode::HTTP_OK);
    }

    public function send(Request $request): Response
    {
        $sendOtpValidator = SendOtpValidator::fromRequest($request->all());
        if ($sendOtpValidator->hasErrors()) {
            return Response::send($sendOtpValidator->errorsForApi()[0], StatusCode::HTTP_UNPROCESSABLE_ENTITY);
        }

        try {
            $authenticator = Authenticator::validatedData($sendOtpValidator->all());
            $user = $authenticator->findUser();
            if ($user and !$user->otpExpired()) {
                throw UserApplicationException::otpHasSent();
            }

            $authenticator->sendOtpNotification($authenticator->setOtpForUserEntity());
        } catch (UserApplicationException $exception) {
            return Response::send($exception->getMessage(), StatusCode::HTTP_UNPROCESSABLE_ENTITY);
        }

        return Response::send('کد احراز هویت ارسال شد', StatusCode::HTTP_OK, []);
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

        $verifyOtpValidator = VerifyOtpValidator::fromRequest($request->all());
        if ($verifyOtpValidator->hasErrors()) {
            return Response::send($verifyOtpValidator->errorsForApi()[0], StatusCode::HTTP_UNPROCESSABLE_ENTITY);
        }

        try {
            $authenticator = Authenticator::validatedData($verifyOtpValidator->all())
                ->verifyOtp()
                ->setRequest($request);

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

        return Response::send('', StatusCode::HTTP_OK, ['token' => $token]);
    }
}
