<?php

declare (strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\User\Services\Auth\Contracts;

use App\Core\Authentication\Entities\TemporaryCode;
use App\Core\Authentication\Utilities\OTPSender;
use App\Core\General\Utilities\ModelMetaUtility;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\User\Entities\User;
use App\Core\User\Services\Auth\AuthUtilities;
use App\Core\User\Services\Auth\Types\Authed;
use App\Core\User\Services\Auth\Types\AuthToken;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use PHPUnit\TextUI\XmlConfiguration\Constant;

abstract class AuthProviderAbstract
{
    protected $auther;
    const INVALID_OTP_MSG = 'کد یکبارمصرفی که وارد کردید اشتباه است. کد جدید گرفته و مجدد تلاش کنید.';
    const WELLCOME_MSG = 'سلام. خیلی خوش آمدید...';
    
    public function __construct(
        protected string $uniqueKey
    ) {
        $this->auther = Auth::guard(AuthConfig::$authGuard);
    }

    public function findUser(string $input): ?User
    {
        return User::query()
            ->where('mobile', $input)
            ->orWhere('email', $input)
            ->orWhere('username', $input)
            ->orWhere('national_code', $input)
            ->first()
        ;
    }

    public function logout(?string $token = null): bool
    {
        $userStatus = $this->getUserAuthStatus();
        if (!$userStatus['isLogin']) {
            return false;
        }

        if (null !== $token) {
            $this->auther->user()->withAccessToken($token);

            return true;
        }

        // delete all tokens, essentially logging the user out
        $this->auther->user()->tokens()->delete();
        if ($userStatus['hasSession'] && request()->session()) {
            request()->session()->invalidate();
        }

        return true;
    }

    public function changePassword(User $user, string $pass, string $newPass): Authed
    {
        $resp = new Authed();

        $otpCheck = $this->checkOTPCode($pass);
        if (!$otpCheck) {
            $resp->message = self::INVALID_OTP_MSG;

            return $resp;
        }

        $user->password = Hash::make($newPass);
        $user->save();

        $this->userVerifications($user);

        $resp->user    = $user;
        $resp->token   = $this->loginUser($user);
        $resp->success = true;
        $resp->message = 'رمز عبور شما با موفقیت ثبت شد.';

        return $resp;
    }

    public function resetPassword(User $user, string $code, string $pass, string $repeatPass): Authed
    {
        $resp = new Authed();

        $otpCheck = $this->checkOTPCode($code);
        if (!$otpCheck) {
            $resp->message = self::INVALID_OTP_MSG;

            return $resp;
        }
        
        if($pass !== $repeatPass) {
            $resp->message = 'رمز عبور جدید و تکرار آن یکسان نیستند. مجدد وارد کنید.';

            return $resp;
        }

        $user->password = Hash::make($pass);
        $user->save();

        $this->userVerifications($user);

        $resp->user    = $user;
        $resp->token   = $this->loginUser($user);
        $resp->success = true;
        $resp->message = 'رمز عبور شما با موفقیت تغییر کرد. خوش آمدید';

        return $resp;
    }

    protected function userUniqueKey(User $user): string
    {
        return trim((string) $user->email) .
        trim((string) $user->mobile) .
        trim((string) $user->username) .
        trim((string) $user->national_code);
    }

    protected function verifyMobile(User $user): User
    {
        ModelMetaUtility::addMeta($user, 'mobile_verified', true);

        return $user;
    }

    protected function unVerifyMobile(User $user): User
    {
        ModelMetaUtility::unsetMeta($user, 'mobile_verified');

        return $user;
    }

    protected function getUserAuthStatus(): array
    {
        $status = [
            'isLogin'    => true,
            'hasSession' => false,
        ];

        if (\in_array('web', Route::current()->gatherMiddleware(), true)) {
            $status['hasSession'] = true;
        }

        if (null === $this->auther->user()) {
            $status['isLogin'] = false;
        }

        return $status;
    }

    protected function loginUser(User $user): AuthToken
    {
        $token     = $user->createToken(config('sanctum.token_name'));
        $authToken = new AuthToken();
        Auth::login($user);

        $authToken->token = $token->plainTextToken;
        $authToken->type  = 'Brearer';

        return $authToken;
    }

    protected function startCookieManually()
    {
        $cookieVarName     = request()->session()->getName();
        $sessionID         = request()->session()->getId();
        $sessionExpiration = config('session.lifetime') * 60;
        $cookiePath        = config('session.path');
        $cookieDomain      = config('session.domain') ?? '';

        setcookie($cookieVarName, $sessionID, time() + $sessionExpiration, $cookiePath, $cookieDomain);
    }


    public function sendCode(NotificationChannel $notifType, User|null $user = null)
    {
        $code     = $this->generateOTP($notifType, $user);
        OTPSender::send($code, $this->uniqueKey);
    }

    protected function generateOTP(NotificationChannel $notifType, User|null $user = null): TemporaryCode
    {
        $type = match ($notifType) {
            NotificationChannel::EMAIL => 'email',
            NotificationChannel::SMS   => 'mobile',
            default                 => (is_valid_national_code($this->uniqueKey) ? 'national_code' : 'username')
        };

        $codeLen = setting('_env_sms_verification_code_length', 6);
        $code    = '';
        for ($i = 0; $i < $codeLen; ++$i) {
            $code .= (string) random_int(0, 9);
        }

        $tcode = TemporaryCode::query()->updateOrCreate([
            'type'    => $type,
            'value'   => $this->uniqueKey,
            'user_id' => $user->id ?? null,
        ], [
            'code'       => $code,
            'expires_at' => now()->addMinutes(2),
        ]);

        return $tcode;
    }

    protected function checkOTPCode(string $pass): bool
    {
        return TemporaryCode::query()
            ->where('value', '=', $this->uniqueKey)
            ->where('type', '=', AuthUtilities::keyType($this->uniqueKey))
            ->where('code', '=', $pass)
            ->where('expires_at', '>', now())
            ->exists()
        ;
    }

    protected function userVerifications(User &$user): User
    {
        $type = AuthUtilities::keyType($this->uniqueKey);
        if ('mobile' === $type && !$user->mobile_verified) {
            $user = $user->verifyMobile();
            $user->save();
        } elseif ('email' === $type && !$user->email_verified) {
            $user = $user->verifyEmail();
            $user->save();
        }

        return $user;
    }
}
