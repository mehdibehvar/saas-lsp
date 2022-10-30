<?php

namespace Modules\User\Http\Controllers\Web;

use App\Utilities\ResponseFactory;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\User\Http\Requests\Web\Authentication\RegisterRequest;
use Services\Notification\NotificationService;
use Services\User\AuthService\AuthDTO;
use Services\User\UserService;

class AuthenticationController extends Controller
{
    public function __construct(private readonly UserService         $userService,
                                private readonly NotificationService $notificationService)
    {
    }

    public function register(RegisterRequest $request)
    {
        $input = $request->has('mobile') ? 'mobile' : 'email';
        $authDTO = new AuthDTO();
        $authDTO->{$input} = $request->get($input);

        $user = $this->userService->register($authDTO);

        $otp = $this->userService->generateOTP();
        $this->sendOTP($otp, $input);

        return ResponseFactory::json('کد احراز هویت برای شما ارسال گردید');
    }

    private function sendOTP(string $otp, string $by = 'mobile'): bool
    {
        $notificationData = ['otp' => $otp];

        return match ($by) {
            'mobile' => $this->notificationService->sendEmail($by, $notificationData, 'authentication'),
            'email' => $this->notificationService->sendSMS($by, $notificationData, 'authentication'),
        };
    }
}
