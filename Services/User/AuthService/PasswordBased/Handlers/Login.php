<?php

namespace Services\User\AuthService\PasswordBased\Handlers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Services\Notification\NotificationService;
use Services\User\AuthService\Method;
use Services\User\AuthService\Response;
use Symfony\Component\HttpFoundation\Response as StatusCode;

class Login extends Method
{
    public function __construct(private Request $request, private NotificationService $notificationService)
    {
    }

    public function handle()
    {
        $data = $this->validateData();
        $user = $this->findUser($data);
        if (!$user) {
            throw new \InvalidArgumentException('کاربر یافت نشد');
        }
        if (!Hash::check($data['password'], $user->password)) {
            throw new \InvalidArgumentException('رمز عبور یا شماره موبایل اشتباه است');
        }

        Auth::loginUsingId($user->id);

        return new Response('', StatusCode::HTTP_OK, []);
    }

    protected function validateData(): array
    {
        return $this->request->validate([
            'mobile' => 'required|mobile',
            'password' => 'required|string',
        ]);
    }
}
