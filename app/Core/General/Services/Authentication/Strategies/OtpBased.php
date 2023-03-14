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
        if ($loginValidator->hasErrors()) {
            return Response::send('', StatusCode::HTTP_UNPROCESSABLE_ENTITY, [
                'errors' => $loginValidator->errors(),
            ]);
        }

        try {
            $authenticator = Authenticator::validatedData($loginValidator->all());
            $user = $authenticator->findUser();
            if ($user and !$user->otpExpired()) {
                throw UserApplicationException::otpHasSent();
            }

            if (!$user) {
                $this->register($request);
            }

            $authenticator->sendOtpNotification($authenticator->setOtpForUserEntity());

            setcookie('user_mobile', $loginValidator->get('mobile'), time() + (3600 * 2), '/');
        } catch (UserApplicationException $exception) {
            return Response::send('', StatusCode::HTTP_UNPROCESSABLE_ENTITY, [
                'errors' => [$exception->getMessage()],
            ]);
        }

        return Response::send('کد احراز هویت ارسال شد', StatusCode::HTTP_OK, []);
    }

    public function register(Request $request): Response
    {
        $registerValidator = RegisterValidator::fromRequest($request->all());
        if ($registerValidator->hasErrors()) {
            return Response::send('', StatusCode::HTTP_UNPROCESSABLE_ENTITY, [
                'errors' => $registerValidator->errors(),
            ]);
        }

        try {
            $authenticator = Authenticator::validatedData($registerValidator->all());
            $user = $authenticator->findUser();

            if ($user and $user->otpExpired()) {
                $authenticator->sendOtpNotification($authenticator->setOtpForUserEntity());
            } else if ($registerValidator->checkMobileIsUnique() and $registerValidator->checkEmailIsUnique()) {
                $authenticator->register()->sendOtpNotification($authenticator->setOtpForUserEntity());
            } else {
                throw UserApplicationException::mobileOrEmailAlreadyExists();
            }
        } catch (UserApplicationException $exception) {
            return Response::send('', StatusCode::HTTP_UNPROCESSABLE_ENTITY, [
                'errors' => [$exception->getMessage()],
            ]);
        }

        return Response::send('کد احراز هویت ارسال شد', StatusCode::HTTP_OK);
    }

    public function send(Request $request): Response
    {
        $sendOtpValidator = SendOtpValidator::fromRequest($request->all());
        if ($sendOtpValidator->hasErrors()) {
            return Response::send('', StatusCode::HTTP_UNPROCESSABLE_ENTITY, [
                'errors' => $sendOtpValidator->errors(),
            ]);
        }

        try {
            $authenticator = Authenticator::validatedData($sendOtpValidator->all());
            $user = $authenticator->findUser();
            if ($user and !$user->otpExpired()) {
                throw UserApplicationException::otpHasSent();
            }

            $authenticator->sendOtpNotification();
        } catch (UserApplicationException $exception) {
            return Response::send('', StatusCode::HTTP_UNPROCESSABLE_ENTITY, [
                'errors' => [$exception->getMessage()],
            ]);
        }

        return Response::send('کد احراز هویت ارسال شد', StatusCode::HTTP_OK, []);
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
            return Response::send('', StatusCode::HTTP_UNPROCESSABLE_ENTITY, ['errors' => $verifyOtpValidator->errors()]);
        }

        try {
            $authenticator = Authenticator::validatedData($verifyOtpValidator->all())
                ->verifyOtp();

            if (!is_null($verifyOtpValidator->get('mobile'))) {
                $authenticator->verifyMobile();
            } else {
                $authenticator->verifyEmail();
            }

            $authenticator->login();
            if (isset($_COOKIE['user_mobile'])) {
                unset($_COOKIE['user_mobile']);
            }
        } catch (UserApplicationException $exception) {
            return Response::send($exception->getMessage(), StatusCode::HTTP_UNPROCESSABLE_ENTITY);
        }

        return Response::send('', StatusCode::HTTP_OK, []);
    }
}
