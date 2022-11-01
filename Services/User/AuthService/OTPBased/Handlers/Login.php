<?php

namespace Services\User\AuthService\OTPBased\Handlers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Services\Notification\NotificationService;
use Services\Notification\NotificationServiceType;
use Services\User\AuthService\Method;
use Services\User\AuthService\Response;
use Services\User\AuthService\SetOTPInUserMeta;
use Symfony\Component\HttpFoundation\Response as StatusCode;

class Login extends Method
{
    use SetOTPInUserMeta;

    private OTPCodeGenerator $otpCodeGenerator;
    private string $notificationQueueName;

    public function __construct(private Request $request, private NotificationService $notificationService)
    {
        $this->notificationQueueName = 'authentication';
    }

    public function handle()
    {
        $data = $this->validateData();
        $user = $this->findUser($data);
        if (!$user) {
            throw new \InvalidArgumentException('کاربر یافت نشد');
        }

        $otp = $this->setOTPForUser($user, $this->otpCodeGenerator, Carbon::now()->addMinutes(2));
        $channel = $this->getUserNotificationChannelFromData($data);
        $this->notificationService
            ->setNotificationType(NotificationServiceType::from(ucfirst($channel['key'])))
            ->send($channel['value'], ['otp' => $otp], $this->notificationQueueName);

        return new Response('کد احراز هویت ارسال شد', StatusCode::HTTP_OK, []);
    }

    protected function validateData(): array
    {
        return $this->request->validate([
            'mobile' => 'nullable|mobile',
            'email' => 'required_without:mobile|email',
        ]);
    }
}
