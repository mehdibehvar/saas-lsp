<?php

namespace Services\User\AuthService\PasswordBased\Handlers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Services\Notification\Notification;
use Services\User\AuthService\Method;
use Services\User\AuthService\Response;
use Symfony\Component\HttpFoundation\Response as StatusCode;

class Login extends Method
{
    public function __construct(private Request $request, private Notification $notificationService)
    {
    }

    public function handle()
    {
        $data = $this->validateData();
        if(isset($data['errors'])){
            return new Response('خطا', StatusCode::HTTP_UNPROCESSABLE_ENTITY, $data['errors']);
        }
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
        try {
            return $this->request->validate([
                'email' => 'required|email',
                'password' => 'required|string',
            ]);
        } catch (\Illuminate\Validation\ValidationException $exception) {
            return [
                'errors' => $exception->errors(),
            ];
        }
    }
}
