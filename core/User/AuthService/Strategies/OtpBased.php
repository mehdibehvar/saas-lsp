<?php

namespace Core\User\AuthService\Strategies;

use Core\User\AuthService\Contracts\AuthBasic;
use Core\User\AuthService\Contracts\WithOtp;
use Core\User\AuthService\Utilities\Response;
use Core\User\AuthService\Validators\OtpBased\LoginValidator;
use Core\User\AuthService\Validators\OtpBased\RegisterValidator;
use Core\User\AuthService\Validators\OtpBased\SendOtpValidator;
use Core\User\AuthService\Validators\OtpBased\VerifyOtpValidator;
use Core\User\Exceptions\Business\UserApplicationException;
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
            Authenticator::validatedData($loginValidator->all())->sendOtpNotification();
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
            Authenticator::validatedData($registerValidator->all())->register()->sendOtpNotification();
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
            Authenticator::validatedData($sendOtpValidator->all())->sendOtpNotification();
        } catch (UserApplicationException $exception) {
            return Response::send('', StatusCode::HTTP_UNPROCESSABLE_ENTITY, [
                'errors' => [$exception->getMessage()],
            ]);
        }

        return Response::send('کد احراز هویت ارسال شد', StatusCode::HTTP_OK, []);
    }

    public function verify(Request $request): Response
    {
        $verifyOtpValidator = VerifyOtpValidator::fromRequest($request->all());
        if ($verifyOtpValidator->hasErrors()) {
            return Response::send('', StatusCode::HTTP_UNPROCESSABLE_ENTITY, [
                'errors' => $verifyOtpValidator->errors(),
            ]);
        }

        try {
            $authenticator = Authenticator::validatedData($verifyOtpValidator->all())->verifyOtp();

            if (!is_null($verifyOtpValidator->get('mobile')))
                $authenticator->verifyMobile();
            else
                $authenticator->verifyEmail();

            $authenticator->login();
        } catch (UserApplicationException $exception) {
            return Response::send('', StatusCode::HTTP_UNPROCESSABLE_ENTITY, [
                'errors' => [$exception->getMessage()],
            ]);
        }

        return Response::send('', StatusCode::HTTP_OK, []);
    }
}
