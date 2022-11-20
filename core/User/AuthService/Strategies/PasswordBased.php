<?php

namespace Core\User\AuthService;

use Core\User\AuthService\Validators\PasswordBased\LoginValidator;
use Core\User\AuthService\Validators\PasswordBased\RegisterValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Modules\User\Entities\User;
use Services\User\Exceptions\UserApplicationException;
use Symfony\Component\HttpFoundation\Response as StatusCode;

class PasswordBased implements AuthBasic, WithOtp
{
    use OtpSendable;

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

        $user = $this->findUser($loginValidator->all());
        if (!$user) {
            throw UserApplicationException::userDoesNotExist();
        }

        if (!Hash::check($loginValidator->get('password'), $user->password)) {
            throw UserApplicationException::mobileOrPasswordIsIncorrect();
        }

        Auth::loginUsingId($user->id);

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

        if ($this->findUser($registerValidator->all())) {
            throw UserApplicationException::userExists();
        }

        $user = User::create([
            'display_name' => $registerValidator->get('display_name'),
            'email' => $registerValidator->get('email'),
            'password' => Hash::make($registerValidator->get('password')),
        ]);

        $otp = $this->setOtpForUser($user);

        $this->sendOtp($user, $otp);

        return Response::send('کد احراز هویت برای شما ارسال شد', StatusCode::HTTP_OK, []);
    }

    public function logout(): Response
    {
        Auth::logout();

        return Response::send('با موفقیت خارج شدید', StatusCode::HTTP_OK);
    }

    public function send(Request $request): Response
    {
        // TODO: Implement send() method.
    }

    public function verify(Request $request): Response
    {
        // TODO: Implement verify() method.
    }

    private function findUser(array $data): ?User
    {
        return User::where('mobile', $data['mobile'] ?? '')
            ->orWhere('email', $data['email'] ?? '')->first();
    }
}
