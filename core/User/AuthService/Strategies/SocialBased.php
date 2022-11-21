<?php

namespace Core\User\AuthService\Strategies;

use Core\User\AuthService\Contracts\AuthBasic;
use Core\User\AuthService\Utilities\Response;
use Core\User\AuthService\Validators\OtpBased\LoginValidator;
use Core\User\AuthService\Validators\SocialBased\RegisterValidator;
use Core\User\Exceptions\UserApplicationException;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response as StatusCode;

class SocialBased extends AuthBasic
{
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

        Authenticator::validatedData($loginValidator->all())->login();

        return Response::send('', StatusCode::HTTP_OK, []);
    }

    public function register(Request $request): Response
    {
        $registerValidator = RegisterValidator::fromRequest($request->all());
        if ($registerValidator->hasErrors()) {
            return Response::send('', StatusCode::HTTP_UNPROCESSABLE_ENTITY, [
                'errors' => $registerValidator->errors(),
            ]);
        }

        Authenticator::validatedData($registerValidator->all())->register()->verifyEmail()->login();

        return Response::send('', StatusCode::HTTP_OK, []);
    }
}
