<?php

namespace Core\User\AuthService;

use Core\User\AuthService\Validators\OtpBased\LoginValidator;
use Core\User\AuthService\Validators\OtpBased\RegisterValidator;
use Core\User\AuthService\Validators\OtpBased\SendOtpValidator;
use Core\User\AuthService\Validators\OtpBased\VerifyOtpValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Modules\User\Entities\User;
use Services\User\Exceptions\UserApplicationException;
use Symfony\Component\HttpFoundation\Response as StatusCode;

class OtpBased implements AuthBasic, WithOtp
{
    use OtpSendable;

    /**
     * @throws UserApplicationException
     */
    public function login(Request $request): Response
    {
        $loginValidator = LoginValidator::fromRequest($request->all());
        if ($loginValidator->hasErrors()) {
            return Response::send('', StatusCode::HTTP_UNPROCESSABLE_ENTITY, [
                'errors' => $loginValidator->errors(),
            ]);
        }

        Authenticator::validatedData($loginValidator->all())->sendOtpNotification();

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

        Authenticator::validatedData($registerValidator->all())->register()->sendOtpNotification();

        return Response::send('کد احراز هویت ارسال شد', StatusCode::HTTP_OK);
    }

    public function logout(): Response
    {
        Auth::logout();

        return Response::send('با موفقیت خارج شدید', StatusCode::HTTP_OK);
    }

    public function send(Request $request): Response
    {
        $sendOtpValidator = SendOtpValidator::fromRequest($request->all());
        if ($sendOtpValidator->hasErrors()) {
            return Response::send('', StatusCode::HTTP_UNPROCESSABLE_ENTITY, [
                'errors' => $sendOtpValidator->errors(),
            ]);
        }

        Authenticator::validatedData($sendOtpValidator->all())->sendOtpNotification();

        return Response::send('کد احراز هویت ارسال شد', StatusCode::HTTP_OK, []);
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
        $authenticator = Authenticator::validatedData($verifyOtpValidator->all())->verifyOtp();

        if (!is_null($verifyOtpValidator->get('mobile')))
            $authenticator->verifyMobile();
        else
            $authenticator->verifyEmail();

        $authenticator->login();

        return Response::send('', StatusCode::HTTP_OK, []);
    }
}
