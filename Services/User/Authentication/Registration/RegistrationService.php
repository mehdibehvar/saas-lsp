<?php

namespace Services\User\Authentication\Registration;

use Illuminate\Support\Facades\Notification;
use Modules\User\Entities\User;
use Services\User\Authentication\OTPCodeGenerator;
use Services\User\Exceptions\UserExistsException;

class RegistrationService
{
    private User $user;
    private User $userModel;
    private OTPCodeGenerator $otpCodeGenerator;

    public function __construct(User $userModel)
    {
        $this->userModel = $userModel;
        $this->otpCodeGenerator = new OTPCodeGenerator();
    }

    public function registerUser(string $mobile): self
    {
        if ($this->userModel::findByMobile($mobile)) {
            throw new UserExistsException();
        }

        $this->user = $this->userModel::create([
            'mobile' => $mobile,
        ]);

        return $this;
    }

    public function sendOTP(Notification $notification): bool
    {
        $code = $this->otpCodeGenerator->generate();
        $notification->send($this->user, $code);

        return true;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }
}
