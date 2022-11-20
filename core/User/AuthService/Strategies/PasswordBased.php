<?php

namespace Core\User\AuthService;

use Core\User\AuthService\Validators\PasswordBased\LoginValidator;
use Core\User\AuthService\Validators\PasswordBased\RegisterValidator;
use Core\User\AuthService\Validators\PasswordBased\SendOtpValidator;
use Core\User\AuthService\Validators\PasswordBased\VerifyOtpValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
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

        $user = $this->findUser($sendOtpValidator->all());
        if (!$user) {
            throw UserApplicationException::userDoesNotExist();
        }

        $otp = $this->setOtpForUser($user);

        $this->sendOtp($user, $otp);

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

        $user = $this->findUser($verifyOtpValidator->all());
        if (!$user) {
            throw UserApplicationException::userDoesNotExist();
        }

        if ($user->otp_expires_at->lt(Carbon::now())) {
            throw UserApplicationException::otpHasExpired();
        }

        if ($user->otp != $verifyOtpValidator->get('otp')) {
            throw UserApplicationException::otpIsIncorrect();
        }

        Auth::loginUsingId($user->id);

        $user->otp_expires_at = Carbon::now()->subSecond();
        $user->verifyEmail();
        $user->save();

        return Response::send('', StatusCode::HTTP_OK, []);
    }

    private function findUser(array $data): ?User
    {
        return User::where('mobile', $data['mobile'] ?? '')
            ->orWhere('email', $data['email'] ?? '')->first();
    }
}
