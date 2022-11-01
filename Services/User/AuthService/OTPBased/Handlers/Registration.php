<?php

namespace Services\User\AuthService\OTPBased\Handlers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Modules\User\Entities\User;
use Services\Notification\Notification;
use Services\Notification\NotificationServiceType;
use Services\User\AuthService\Method;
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

    public function __construct(private Request $request, private Notification $notificationService)
    {
        $this->userModel = new User();
        $this->otpCodeGenerator = new OTPCodeGenerator();
        $this->notificationQueueName = 'authentication';
    }

    public function handle()
    {
        $data = $this->validateData();
        $user = $this->createUser($data);
        $otp = $this->setOTPForUser($user, $this->otpCodeGenerator, Carbon::now()->addMinutes(2));
        $channel = $this->getUserNotificationChannelFromData($data);
        $this->notificationService
            ->setNotificationType(NotificationServiceType::from(ucfirst($channel['key']))->value)
            ->send($channel['value'], ['otp' => $otp], $this->notificationQueueName);

        return new Response('کد احراز هویت برای شما ارسال شد', StatusCode::HTTP_OK, ['data' => $user]);
    }

    private function createUser(array $data)
    {
        if ($this->findUser($data)) {
            throw new UserExistsException();
        }

        return $this->userModel::create([
            'mobile' => $data['mobile'],
            'email' => $data['email'] ?? null,
            'code' => Str::random(6),
        ]);
    }

    protected function validateData(): array
    {
        return $this->request->validate([
            'mobile' => 'nullable|mobile',
            'email' => 'required_without:mobile|email',
        ]);
    }
}
