<?php

namespace Services\User\AuthService\OTPBased\Handlers;

use App\Utilities\ResponseFactory;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Modules\User\Entities\User;
use Services\Notification\NotificationService;
use Services\User\AuthService\Method;
use Services\User\AuthService\Response;
use Services\User\Exceptions\UserExistsException;
use Symfony\Component\HttpFoundation\Response as StatusCode;

class Registration implements Method
{
    private User $userModel;
    private OTPCodeGenerator $otpCodeGenerator;

    public function __construct(private Request $request, private NotificationService $notificationService)
    {
        $this->userModel = new User();
        $this->otpCodeGenerator = new OTPCodeGenerator();
    }

    public function handle()
    {
        $data = $this->validateData();
        $user = $this->createUser($data);
        $otp = $this->setOTPForUser($user);
        $this->notificationService->sendSMS($data['mobile'], ['otp' => $otp], 'authentication');

        return new Response('کد احراز هویت برای شما ارسال شد', StatusCode::HTTP_OK, ['data' => $user]);
    }

    private function createUser(array $data)
    {
        if ($this->checkUserExists($data)) {
            throw new UserExistsException();
        }

        return $this->userModel::create([
            'mobile' => $data['mobile'] ?? '28374632',
            'email' => $data['email'] ?? 'asdasd',
            'password' => '11111',
            'slug' => '11111',
            'hash' => '11111',
            'real_name' => '11111',
            'display_name' => '11111',
            'status' => 1,
            'persona_ids' => '{}',
            'wallet_balance' => 0,
        ]);
    }

    private function validateData(): array
    {
        return $this->request->validate([
            'mobile' => 'nullable|mobile',
            'email' => 'required_without:mobile|email',
        ]);
    }

    private function checkUserExists(array $data): bool
    {
        return $this->userModel::where('mobile', $data['mobile'] ?? '')
            ->orWhere('email', $data['email'] ?? '')->count();
    }

    private function setOTPForUser(User $user): string
    {
        $otp = $this->otpCodeGenerator->generate();
        $user->otp = $otp;
        $user->otp_expires_at = Carbon::now()->addMinutes(2);
        $user->save();

        return $otp;
    }
}
