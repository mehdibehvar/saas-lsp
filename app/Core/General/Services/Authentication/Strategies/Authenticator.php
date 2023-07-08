<?php

namespace App\Core\General\Services\Authentication\Strategies;

use App\Core\General\Services\Authentication\Events\TwoFaEvent;
use App\Core\General\Services\Authentication\Exceptions\Business\UserApplicationException;
use App\Core\General\Services\Authentication\Notifications\TwoFaOtoEmailNotification;
use App\Core\General\Services\Authentication\Notifications\TwoFaOtpNotification;
use App\Core\General\Services\Authentication\Utilities\OtpGenerator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use App\Core\User\Entities\User;

class Authenticator
{
    private array $validatedData;

    public ?User $user;

    public static function data(array $data): self
    {
        $authenticator = new self;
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

        $data = $this->validatedData;

        $user = new User;
        $user->mobile = $data['mobile'] ?? null;
        $user->email = $data['email'] ?? null;
        $user->national_code = $data['national_code'] ?? null;
        $user->username = $data['username'] ?? null;
        $user->display_name = $data['name'] ?? ($data['display_name'] ?? null);
        $user->real_name = $data['name'] ?? ($data['real_name'] ?? $data['display_name'] ?? null);
        $user->password = isset($data['password']) ? Hash::make($data['password']) : null;
        $user->save();
        $this->user = $user;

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

//        if ($this->user->otp_expires_at->lt(Carbon::now())) {
//            throw UserApplicationException::otpHasExpired();
//        }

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

        if (is_valid_email($this->validatedData['input'])) {
            $this->user->notify(new TwoFaOtoEmailNotification($otp));
        } else {
            $this->user->notify(new TwoFaOtpNotification($otp));
        }
    }

    public function user(): ?User
    {
        $mobile = $this->validatedData['mobile'] ?? ($this->validatedData['input'] ?? '');
        $email = $this->validatedData['email'] ?? ($this->validatedData['input'] ?? '');
        $username = $this->validatedData['username'] ?? ($this->validatedData['input'] ?? '');
        $nationalCode = $this->validatedData['national_code'] ?? ($this->validatedData['input'] ?? '');

        return $this->user ?? User::query()
            ->where('mobile', $mobile)
            ->orWhere('email', $email)
            ->orWhere('username', $username)
            ->orWhere('national_code', $nationalCode)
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

    public function setUser(User $user): self
    {
        $this->user = $user;

        return $this;
    }
}
