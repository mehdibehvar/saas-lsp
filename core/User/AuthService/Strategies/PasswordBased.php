<?php

namespace Core\User\AuthService\Strategies;

use Core\User\AuthService\Contracts\AuthBasic;
use Core\User\AuthService\Contracts\WithOtp;
use Core\User\AuthService\Utilities\Response;
use Core\User\AuthService\Validators\PasswordBased\LoginValidator;
use Core\User\AuthService\Validators\PasswordBased\RegisterValidator;
use Core\User\AuthService\Validators\PasswordBased\SendOtpValidator;
use Core\User\AuthService\Validators\PasswordBased\VerifyOtpValidator;
use Core\User\Exceptions\UserApplicationException;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response as StatusCode;

class PasswordBased extends AuthBasic implements WithOtp
{
    /**
     * @throws UserApplicationException
     */
    public function login(Request $request): Response
    {
        $loginValidator = LoginValidator::fromRequest($request->all());
        if ($loginValidator->hasErrors()) {
            return Response::send('اطلاعات وارد شده صحیح نمیباشند', StatusCode::HTTP_UNPROCESSABLE_ENTITY, [
                'errors' => $loginValidator->errors(),
            ]);
        }

        Authenticator::validatedData($loginValidator->all())->passwordMatches()->login();

        return Response::send('شما با موفقیت لاگین شدید', StatusCode::HTTP_OK);
    }

    /**
     * @throws UserApplicationException
     */
    public function register(Request $request): Response
    {
        $registerValidator = RegisterValidator::fromRequest($request->all());
        if ($registerValidator->hasErrors()) {
            return Response::send('', StatusCode::HTTP_UNPROCESSABLE_ENTITY, [
                'errors' => $registerValidator->errors(),
            ]);
        }

        Authenticator::validatedData($registerValidator->all())->register()->sendOtpNotification();

        return Response::send('کد احراز هویت برای شما ارسال شد', StatusCode::HTTP_OK, []);
    }

    /**
     * @throws UserApplicationException
     */
    public function send(Request $request): Response
    {
        $sendOtpValidator = SendOtpValidator::fromRequest($request->all());
        if ($sendOtpValidator->hasErrors()) {
            return Response::send('', StatusCode::HTTP_UNPROCESSABLE_ENTITY, [
                'errors' => $sendOtpValidator->errors(),
            ]);
        }

        Authenticator::validatedData($sendOtpValidator->all())->sendOtpNotification();

        return Response::send('کد احراز هویت ارسال شد', StatusCode::HTTP_OK);
    }

    /**
     * @throws UserApplicationException
     */
    public function verify(Request $request): Response
    {
        $verifyOtpValidator = VerifyOtpValidator::fromRequest($request->all());
        if ($verifyOtpValidator->hasErrors()) {
            return Response::send('', StatusCode::HTTP_UNPROCESSABLE_ENTITY, [
                'errors' => $verifyOtpValidator->errors(),
            ]);
        }

        Authenticator::validatedData($verifyOtpValidator->all())->verifyOtp()->verifyEmail()->login();

        return Response::send('', StatusCode::HTTP_OK, []);
    }
}
