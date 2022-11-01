<?php

namespace Services\User\AuthService\PasswordBased\Handlers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Modules\User\Entities\User;
use Services\Notification\NotificationService;
use Services\Notification\NotificationServiceType;
use Services\User\AuthService\Method;
use Services\User\AuthService\OTPBased\Handlers\OTPCodeGenerator;
use Services\User\AuthService\Response;
use Services\User\AuthService\SetOTPInUserMeta;
use Services\User\Exceptions\UserExistsException;
use Symfony\Component\HttpFoundation\Response as StatusCode;

class Registration extends Method
{
    use SetOTPInUserMeta;

    private User $userModel;
    private OTPCodeGenerator $otpCodeGenerator;
    private string $notificationQueueName;

    public function __construct(private Request $request, private NotificationService $notificationService)
    {
        $this->userModel = new User();
        $this->notificationQueueName = 'authentication';
    }

    public function handle()
    {
        $data = $this->validateData();
        if ($this->findUser($data)) {
            throw new UserExistsException();
        }

        $user = $this->createUser($data);
        $otp = $this->setOTPForUser($user, $this->otpCodeGenerator, Carbon::now()->addMinutes(2));
        $channel = $this->getUserNotificationChannelFromData($data);
        $this->notificationService
            ->setNotificationType(NotificationServiceType::from(ucfirst($channel['key'])))
            ->send($channel['value'], ['otp' => $otp], $this->notificationQueueName);

        return new Response('اطلاعات شما ثبت شد', StatusCode::HTTP_OK, []);
    }

    private function createUser(array $data)
    {
        if ($this->findUser($data)) {
            throw new UserExistsException();
        }

        return $this->userModel::create([
            'mobile' => $data['mobile'],
            'email' => $data['email'] ?? null,
            'password' => Hash::make($data['password']),
        ]);
    }

    protected function validateData(): array
    {
        return $this->request->validate([
            'display_name' => 'required|string|max:255',
            'mobile' => 'required|mobile',
            'email' => 'required_without:mobile|email',
            'password' => 'required|string',
            'password_confirmation' => 'required|confirmed',
        ]);
    }
}
