<?php

namespace App\Core\General\Services\Authentication\Strategies;

use App\Core\General\Services\Authentication\Exceptions\Business\UserApplicationException;
use App\Core\General\Services\Authentication\Utilities\OtpGenerator;
use App\Core\General\Services\Notification\NotificationService;
use App\Core\General\Services\Notification\NotificationServiceType;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Core\User\Entities\User;

class Authenticator
{
    private bool $twoFactor = false;
    private bool $cookieBased = true;
    private array $validatedData;
    private ?User $user;

    public static function validatedData(array $data): self
    {
        $authenticator = new self();
        $authenticator->validatedData = $data;
        $authenticator->user = $authenticator->findUser();
        return $authenticator;
    }

    public function login(): self
    {
        if (!$this->user) {
            throw UserApplicationException::userDoesNotExist();
        }

        Auth::loginUsingId($this->user->id);

        return $this;
    }

    public function register(): self
    {
        if ($this->user) {
            throw UserApplicationException::userExists();
        }

        $userRegistrationData = [];
        if (!is_null($this->validatedData['mobile'] ?? null)) {
            $userRegistrationData['mobile'] = $this->validatedData['mobile'];
        }

        if (!is_null($this->validatedData['email'] ?? null)) {
            $userRegistrationData['email'] = $this->validatedData['email'];
        }

        if (!is_null($this->validatedData['display_name'] ?? null)) {
            $userRegistrationData['display_name'] = $this->validatedData['display_name'];
        }

        if (!is_null($this->validatedData['password'] ?? null)) {
            $userRegistrationData['password'] = Hash::make($this->validatedData['password']);
        }

        if (!is_null($this->validatedData['name'] ?? null)) {
            $userRegistrationData['display_name'] = $this->validatedData['name'];
        }

        $userRegistrationData['code'] = Str::random(6);

        $this->user = User::create($userRegistrationData);

        return $this;
    }

    public function jwtBased(): self
    {
        $this->cookieBased = false;

        return $this;
    }

    public function verifyOtp(): self
    {
        if (!$this->user) {
            throw UserApplicationException::userDoesNotExist();
        }

        if ($this->user->otp_expires_at->lt(Carbon::now())) {
            throw UserApplicationException::otpHasExpired();
        }

        if ($this->user->otp != $this->validatedData['otp']) {
            throw UserApplicationException::otpIsIncorrect();
        }

        $this->user->otp_expires_at = Carbon::now()->subSecond();
        $this->user->save();

        return $this;
    }

    public function verifyEmail(): self
    {
        $this->user->verifyEmail()->save();

        return $this;
    }

    public function verifyMobile(): self
    {
        $this->user->verifyMobile()->save();

        return $this;
    }

    public function checkEmailVerified(): self
    {
        if (!$this->user->emailVerified()) {
            throw UserApplicationException::emailIsNotVerified();
        }

        return $this;
    }

    public function passwordMatches(): self
    {
        if (!Hash::check($this->validatedData['password'], $this->user->password)) {
            throw UserApplicationException::mobileOrPasswordIsIncorrect();
        }

        return $this;
    }

    public function sendOtpNotification(): void
    {
        if (!$this->user) {
            throw UserApplicationException::userDoesNotExist();
        }

        $this->twoFactor = true;

        $notificationService = new NotificationService();

        if (!is_null($this->user->email)) {
            $via = $this->user->email;
            $notificationService->setNotificationType(NotificationServiceType::Email->value);
        } else {
            $via = $this->user->mobile;
            $notificationService->setNotificationType(NotificationServiceType::Sms->value);
        }

        $notificationService->send($via, ['otp' => $this->setOtpForUserEntity()]);
    }

    public function findUser()
    {
        return User::where('mobile', $this->validatedData['mobile'] ?? '')
            ->orWhere('email', $this->validatedData['email'] ?? '')->first();
    }

    public function latestOtpMustNotBeExpired(): self
    {
        if ($this->user and !$this->user->otpExpired()) {
            throw UserApplicationException::otpHasSent();
        }

        return $this;
    }

    public function emailMustNotBeVerified(): self
    {
        if ($this->user and $this->user->emailVerified()) {
            throw UserApplicationException::emailIsAlreadyVerified();
        }

        return $this;
    }

    private function setOtpForUserEntity(): string|int
    {
        $otp = OtpGenerator::generateNumber();
        $this->user->otp = $otp;
        $this->user->otp_expires_at = Carbon::now()->addMinutes(2);
        $this->user->save();

        return $otp;
    }
}
