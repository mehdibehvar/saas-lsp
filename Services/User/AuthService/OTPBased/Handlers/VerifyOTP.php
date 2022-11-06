<?php

namespace Services\User\AuthService\OTPBased\Handlers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Services\User\AuthService\Method;
use Services\User\AuthService\Response;
use Symfony\Component\HttpFoundation\Response as StatusCode;

class VerifyOTP extends Method
{
    public function __construct(private Request $request)
    {
    }

    public function handle()
    {
        $data = $this->validateData();
        if (isset($data['errors'])) {
            return new Response('خطا', StatusCode::HTTP_UNPROCESSABLE_ENTITY, $data['errors']);
        }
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

        Auth::loginUsingId($user->id);
        $user->otp_expires_at = Carbon::now()->subSecond();
        if (!is_null($data['mobile']))
            $user->verifyMobile();
        else
            $user->verifyEmail();
        $user->save();

        return new Response('', StatusCode::HTTP_OK, []);
    }

    protected function validateData(): array
    {
        try {
            return $this->request->validate([
                'mobile' => 'nullable|mobile',
                'email' => 'required_without:mobile|email',
                'otp' => 'required|numeric',
            ]);
        } catch (\Illuminate\Validation\ValidationException $exception) {
            return [
                'errors' => $exception->errors(),
            ];
        }
    }
}
