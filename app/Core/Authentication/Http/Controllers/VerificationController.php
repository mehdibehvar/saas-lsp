<?php

namespace App\Core\Authentication\Http\Controllers;

use App\Core\Authentication\AuthService\Exceptions\AuthExceptions;
use App\Core\Authentication\Entities\TemporaryCode;
use App\Core\Authentication\Notifications\VerificationCodeNotification;
use App\Core\Authentication\Utilities\Verification;
use App\Core\Authentication\Validators\SendVerificationCodeValidator;
use App\Core\Authentication\Validators\VerifyVerificationCodeValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class VerificationController
{
    public function send(Request $request)
    {
        $validator = SendVerificationCodeValidator::fromRequest($request->all());
        if ($validator->hasErrors()) {
            return JsonResponse::unprocessableEntity($validator->errorsForApi()[0]);
        }

        $input = $validator->get('input');
        if (TemporaryCode::existsValidCode($input)) {
            return JsonResponse::unprocessableEntity('کد احراز هویت برای شما قبلا ارسال شده است.');
        }

        $otp = TemporaryCode::new($input, UserService::userId());
        Notification::route($otp->type->channel(), $input)
            ->notify(new VerificationCodeNotification($otp, $request->app_signature));

        return JsonResponse::success('کد احراز هویت ارسال شد.');
    }

    public function form()
    {
        /** @var User $user */
        $user = UserService::user();
        $verificationFields = get_verification_fields();
        if (
            (!in_array('email', $verificationFields) || $user->emailVerified()) &&
            (!in_array('mobile', $verificationFields) || $user->mobileVerified())
        ) {
            return WebResponse::redirect('dashboard');
        }

        return WebResponse::view('pages.auth.verify', compact('user'));
    }

    public function verify(Request $request)
    {
        $validator = VerifyVerificationCodeValidator::fromRequest($request->all());
        if ($validator->hasErrors()) {
            return JsonResponse::unprocessableEntity($validator->errorsForApi()[0]);
        }

        /** @var User $user*/
        $user = UserService::user();
        $data = $validator->only(['input', 'otp']);
        try {
            TemporaryCode::verify($data);
            Verification::verifyUserInput($user, $data['input']);
        }catch (AuthExceptions $e) {
            return JsonResponse::unprocessableEntity($e->getMessage());
        }

        return JsonResponse::success('تایید شد.');
    }
}
