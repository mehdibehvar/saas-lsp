<?php

namespace Services\User\AuthService\SocialBased\Handlers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Modules\User\Entities\User;
use Services\Notification\Notification;
use Services\User\AuthService\Method;
use Services\User\AuthService\OTPCodeGenerator;
use Services\User\AuthService\Response;
use Services\User\AuthService\SetOTPInUserMeta;
use Services\User\Exceptions\UserExistsException;
use Symfony\Component\HttpFoundation\Response as StatusCode;

class Registration extends Method
{
    private User $userModel;
    private string $notificationQueueName;
    private OTPCodeGenerator $otpCodeGenerator;

    public function __construct(private Request $request, private Notification $notificationService)
    {
        $this->userModel = new User();
        $this->notificationQueueName = 'authentication';
        $this->otpCodeGenerator = new OTPCodeGenerator();
    }

    public function handle()
    {
        $data = $this->validateData();
        if (isset($data['errors'])) {
            return new Response('خطا', StatusCode::HTTP_UNPROCESSABLE_ENTITY, $data['errors']);
        }
        if ($this->findUser($data)) {
            throw new UserExistsException();
        }

        $user = $this->createUser($data);
        $user->verifyEmail();
        Auth::loginUsingId($user->id);

        return new Response('کد احراز هویت برای شما ارسال شد', StatusCode::HTTP_OK, []);
    }

    private function createUser($data)
    {
        if ($this->findUser($data)) {
            throw new UserExistsException();
        }

        return $this->userModel::create([
            'display_name' => $data['name'] ?? null,
            'email' => $data['email'],
            'code' => Str::random(6),
        ]);
    }

    protected function validateData(): array
    {
        try {
            return $this->request->validate([
                'name' => 'nullable|string',
                'email' => 'required|email',
            ]);
        } catch (\Illuminate\Validation\ValidationException $exception) {
            return [
                'errors' => $exception->errors(),
            ];
        }
    }
}
