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
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response as StatusCode;

class OtpBased extends AuthBasic implements WithOtp
{
    public function login(Request $request): Response
    {
        $loginValidator = LoginValidator::fromRequest($request->all());
        if($loginValidator->hasErrors() or $loginValidator->hasCustomError()){
            return Response::send($loginValidator->errorsForApi()[0], StatusCode::HTTP_UNPROCESSABLE_ENTITY);
        }

        try {
            $authenticator = Authenticator::data($loginValidator->all());
            $user = $authenticator->user();

            if (!$user) {
                return $this->register($request);
            }

            if (!$user->otpExpired()) {
                throw UserApplicationException::otpHasSent();
            }

            $authenticator->sendOtpNotification($authenticator->setOtpForUser());

            if (!$request->is('api/*')) {
                setcookie($this->userInputCookieName, $loginValidator->get('input'), $this->userInputExpirationTimeForCookie, '/');
            }
        } catch (UserApplicationException $exception) {
            return Response::send($exception->getMessage(), StatusCode::HTTP_UNPROCESSABLE_ENTITY);
        }

        return Response::send('کد احراز هویت ارسال شد', StatusCode::HTTP_OK, []);
    }

    public function register(Request $request): Response
    {
        $registerValidator = RegisterValidator::fromRequest($request->all());
        if($registerValidator->hasErrors() or $registerValidator->hasCustomError()){
            return Response::send($registerValidator->errorsForApi()[0], StatusCode::HTTP_UNPROCESSABLE_ENTITY);
        }

        try {
            $authenticator = Authenticator::data($registerValidator->all());
            $user = $authenticator->user();
            if ($user and $user->otpExpired()) {
                $authenticator->sendOtpNotification($authenticator->setOtpForUser());
                return Response::send('کد احراز هویت ارسال شد', StatusCode::HTTP_OK);
            }

            $authenticator->register()->sendOtpNotification($authenticator->setOtpForUser());
        } catch (UserApplicationException $exception) {
            return Response::send($exception->getMessage(), StatusCode::HTTP_UNPROCESSABLE_ENTITY);
        }

        return Response::send('کد احراز هویت ارسال شد', StatusCode::HTTP_OK);
    }

    public function send(Request $request): Response
    {
        $sendOtpValidator = SendOtpValidator::fromRequest($request->all());
        if($sendOtpValidator->hasErrors() or $sendOtpValidator->hasCustomError()){
            return Response::send($sendOtpValidator->errorsForApi()[0], StatusCode::HTTP_UNPROCESSABLE_ENTITY);
        }

        try {
            $authenticator = Authenticator::data($sendOtpValidator->all());
            $user = $authenticator->user();
            if ($user and !$user->otpExpired()) {
                throw UserApplicationException::otpHasSent();
            }

            $authenticator->sendOtpNotification($authenticator->setOtpForUser());
        } catch (UserApplicationException $exception) {
            return Response::send($exception->getMessage(), StatusCode::HTTP_UNPROCESSABLE_ENTITY);
        }

        return Response::send('کد احراز هویت ارسال شد', StatusCode::HTTP_OK, []);
    }
}
