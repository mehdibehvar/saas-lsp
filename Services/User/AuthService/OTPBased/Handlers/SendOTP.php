<?php

namespace Services\User\AuthService\OTPBased\Handlers;

use Illuminate\Http\Request;
use Services\Notification\Notification;
use Services\User\AuthService\Method;
use Services\User\AuthService\OTPCodeGenerator;
use Services\User\AuthService\Response;
use Services\User\AuthService\SetOTPInUserMeta;
use Symfony\Component\HttpFoundation\Response as StatusCode;

class SendOTP extends Method
{
    use SetOTPInUserMeta;

    private OTPCodeGenerator $otpCodeGenerator;
    private string $notificationQueueName;

    public function __construct(private Request $request, private Notification $notificationService)
    {
        $this->otpCodeGenerator = new OTPCodeGenerator();
        $this->notificationQueueName = 'authentication';
    }

    public function handle()
    {
        $data = $this->validateData();
        $user = $this->findUser($data);

        $this->setOTPForUserAndSendNotification($user, $data, $this->otpCodeGenerator);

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
