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

        $user = $this->findUser($loginValidator->all());
        if (!$user) {
            throw UserApplicationException::userDoesNotExist();
        }

        Auth::loginUsingId($user->id);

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

        if ($this->findUser($registerValidator->all())) {
            throw UserApplicationException::userExists();
        }

        $userRegistrationData = [];
        if (!is_null($registerValidator->get('name'))) {
            $userRegistrationData['mobile'] = $registerValidator->get('mobile');
        } else {
            $userRegistrationData['email'] = $registerValidator->get('email');
        }

        $user = User::create($userRegistrationData);

        $user->verifyEmail();
        Auth::loginUsingId($user->id);

        return Response::send('کد احراز هویت برای شما ارسال شد', StatusCode::HTTP_OK, []);
    }

    public function logout(): Response
    {
        Auth::logout();

        return Response::send('', StatusCode::HTTP_OK, []);
    }

    private function findUser(array $data): ?User
    {
        return User::where('mobile', $data['mobile'] ?? '')
            ->orWhere('email', $data['email'] ?? '')->first();
    }
}
