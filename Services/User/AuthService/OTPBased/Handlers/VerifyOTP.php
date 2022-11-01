<?php

namespace Services\User\AuthService\OTPBased\Handlers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Modules\User\Entities\User;
use Services\User\AuthService\Method;
use Services\User\AuthService\Response;
use Symfony\Component\HttpFoundation\Response as Status;

class VerifyOTP extends Method
{
    private User $userModel;

    public function __construct(private Request $request)
    {
        $this->userModel = new User();
    }

    public function handle()
    {
        $data = $this->validateData();
        $user = $this->findUser($data);
        if (!$user) {
            throw new \InvalidArgumentException('کاربر یافت نشد');
        }

        if ($user->otp_expires_at->lt(Carbon::now())) {
            throw new \InvalidArgumentException('کد احراز هویت منقضی شده است');
        }

        if ($user->otp != $data['otp']) {
            throw new \InvalidArgumentException('کد احراز هویت نادرست است');
        }

        return new Response('', Status::HTTP_OK, []);
    }

    protected function validateData(): array
    {
        return $this->request->validate([
            'mobile' => 'nullable|mobile',
            'email' => 'required_without:mobile|email',
            'otp' => 'required|numeric',
        ]);
    }
}
