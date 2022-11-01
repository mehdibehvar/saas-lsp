<?php

namespace Services\User\AuthService\OTPBased\Handlers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Modules\User\Entities\User;
use Services\Notification\NotificationService;
use Services\Notification\NotificationServiceType;
use Services\User\AuthService\Method;
use Services\User\AuthService\Response;
use Symfony\Component\HttpFoundation\Response as Status;

class SendOTP extends Method
{
    use SetOTPInUserMeta;

    private User $userModel;
    private OTPCodeGenerator $otpCodeGenerator;
    private string $notificationQueueName;

    public function __construct(private Request $request, private NotificationService $notificationService)
    {
        $this->userModel = new User();
        $this->otpCodeGenerator = new OTPCodeGenerator();
        $this->notificationQueueName = 'authentication';
    }

    public function handle()
    {
        $data = $this->validateData();
        $user = $this->findUser($data);

        $otp = $this->setOTPForUser($user, $this->otpCodeGenerator, Carbon::now()->addMinutes(2));
        $channel = $this->getUserNotificationChannelFromData($data);
        $this->notificationService
            ->setNotificationType(NotificationServiceType::from(ucfirst($channel['key'])))
            ->send($channel['value'], ['otp' => $otp], $this->notificationQueueName);

        return new Response('کد احراز هویت ارسال شد', Status::HTTP_OK, []);
    }

    protected function validateData(): array
    {
        return $this->request->validate([
            'mobile' => 'nullable|mobile',
            'email' => 'required_without:mobile|email',
        ]);
    }
}
