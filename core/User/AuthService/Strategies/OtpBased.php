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

        $user = $this->findUser($loginValidator->all());
        if (!$user) {
            throw UserApplicationException::userDoesNotExist();
        }

        $otp = $this->setOtpForUser($user);

        $this->sendOtp($user, $otp);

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

        if (!is_null($registerValidator->get('mobile'))) {
            $userRegistrationData = ['mobile' => $registerValidator->get('mobile')];
        } else {
            $userRegistrationData = ['email' => $registerValidator->get('email')];
        }

        $user = User::create($userRegistrationData);

        $otp = $this->setOtpForUser($user);

        $this->sendOtp($user, $otp);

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

        $user = $this->findUser($sendOtpValidator->all());

        $otp = $this->setOtpForUser($user);

        $this->sendOtp($user, $otp);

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
        if (!is_null($verifyOtpValidator->get('mobile')))
            $user->verifyMobile();
        else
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
