<?php

namespace App\Core\General\Services\Authentication\Strategies;

use App\Core\General\Services\Authentication\Contracts\AuthBasic;
use App\Core\General\Services\Authentication\Exceptions\Business\UserApplicationException;
use App\Core\General\Services\Authentication\Utilities\Response;
use App\Core\General\Services\Authentication\Validators\SocialBased\LoginValidator;
use App\Core\General\Services\Authentication\Validators\SocialBased\RegisterValidator;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response as StatusCode;

class SocialBased extends AuthBasic
{
    public function login(Request $request): Response
    {
        $loginValidator = LoginValidator::fromRequest($request->all());
        if($loginValidator->hasErrors() or $loginValidator->hasCustomError()){
            return Response::send($loginValidator->errorsForApi()[0], StatusCode::HTTP_UNPROCESSABLE_ENTITY);
        }

        try {
            Authenticator::data($loginValidator->all())->login();
        } catch (UserApplicationException $exception) {
            return Response::send('', StatusCode::HTTP_UNPROCESSABLE_ENTITY, [
                'errors' => [$exception->getMessage()],
            ]);
        }

        return Response::send('', StatusCode::HTTP_OK, []);
    }

    public function register(Request $request): Response
    {
        $registerValidator = RegisterValidator::fromRequest($request->all());
        if($registerValidator->hasErrors() or $registerValidator->hasCustomError()){
            return Response::send($registerValidator->errorsForApi()[0], StatusCode::HTTP_UNPROCESSABLE_ENTITY);
        }

        try {
            Authenticator::data($registerValidator->all())->register()->verifyEmail()->login();
        } catch (UserApplicationException $exception) {
            return Response::send('', StatusCode::HTTP_UNPROCESSABLE_ENTITY, [
                'errors' => [$exception->getMessage()],
            ]);
        }

        return Response::send('', StatusCode::HTTP_OK, []);
    }
}
