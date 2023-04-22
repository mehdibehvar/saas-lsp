<?php

namespace App\Core\General\Services\Authentication\Strategies;

use App\Core\General\Services\Authentication\Exceptions\Business\UserApplicationException;
use App\Core\General\Services\Authentication\Utilities\OtpGenerator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Core\User\Entities\User;
use Illuminate\Http\Request;

class Authenticator
{
    private array $validatedData;
    private ?User $user;

    public static function data(array $data): self
    {
        $authenticator = new self();
        $authenticator->validatedData = $data;
        $authenticator->user = $authenticator->user();
        return $authenticator;
    }

    public function login(): string
    {
        if (!$this->user) {
            throw UserApplicationException::userDoesNotExist();
        }

        $token = $this->user->createToken(config('sanctum.token_name'));

        return $token->plainTextToken;
    }

    public function register(): self
    {
        if ($this->user) {
            throw UserApplicationException::userExists();
        }

        $userRegistrationData = [];
        if (is_valid_mobile($this->validatedData['input'])) {
            $userRegistrationData['mobile'] = $this->validatedData['input'];
        }

        if (is_valid_email($this->validatedData['input'])) {
            $userRegistrationData['email'] = $this->validatedData['input'];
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

        $userRegistrationData['code'] = User::generateCode();

        $this->user = User::create($userRegistrationData);

        return $this;
    }

    public function verifyOtp(): bool
    {
        if (!$this->user) {
            throw UserApplicationException::userDoesNotExist();
        }

        if ($this->user->otp != $this->validatedData['otp']) {
            throw UserApplicationException::otpIsIncorrect();
        }

        if ($this->user->otp_expires_at->lt(Carbon::now())) {
            throw UserApplicationException::otpHasExpired();
        }

        $this->user->otp_expires_at = Carbon::now()->subSecond();
        $this->user->save();

        return true;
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

    public function passwordMatches(): self
    {
        if (!Hash::check($this->validatedData['password'], $this->user->password)) {
            throw UserApplicationException::mobileOrPasswordIsIncorrect();
        }

        return $this;
    }

    public function sendOtpNotification(string|int $otp): void
    {
        if (!$this->user) {
            throw UserApplicationException::userDoesNotExist();
        }

        $this->twoFactor = true;

        /*$notificationService = new NotificationService();

        if (!is_null($this->user->email)) {
            $via = $this->user->email;
            $notificationService->setNotificationType(NotificationServiceType::Email->value);
        } else {
            $via = $this->user->mobile;
            $notificationService->setNotificationType(NotificationServiceType::Sms->value);
        }

        $notificationService->send($via, ['otp' => $this->setOtpForUserEntity()]);*/
    }

    public function user(): ?User
    {
        return User::where('mobile', $this->validatedData['input'] ?? '')
            ->orWhere('email', $this->validatedData['input'] ?? '')
            ->first();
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

    public function setOtpForUser(): string|int
    {
        $otp = OtpGenerator::generateNumber();
        $this->user->otp = $otp;
        $this->user->otp_expires_at = Carbon::now()->addMinutes(2);
        $this->user->save();

        return $otp;
    }
}
