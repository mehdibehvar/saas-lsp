<?php

namespace Core\User\AuthService;

use Core\User\AuthService\Validators\OtpBased\LoginValidator;
use Core\User\AuthService\Validators\SocialBased\RegisterValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\User\Entities\User;
use Services\User\Exceptions\UserApplicationException;
use Symfony\Component\HttpFoundation\Response as StatusCode;

class Social implements AuthBasic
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

    public function logout(): Response
    {
        Auth::logout();

        return Response::send('', StatusCode::HTTP_OK, []);
    }
}
