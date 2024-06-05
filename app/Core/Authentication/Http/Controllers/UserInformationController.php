<?php

namespace App\Core\Authentication\Http\Controllers;

use App\Core\Authentication\Entities\TemporaryCode;
use App\Core\Authentication\Utilities\OTPSender;
use App\Core\Authentication\Validators\EmailUpdateValidator;
use App\Core\Authentication\Validators\MobileUpdateValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserInformationController
{
    public function mobileUpdate(Request $request)
    {
        // If this condition is not checked, in case the mobile value is null, it will be changed to an empty string value
        if ($request->has('input')) {
            $request->merge([
                'mobile' => str_replace('+98', '0', number_to_en($request->get('input')))
            ]);
        }
        $validator = MobileUpdateValidator::fromRequest($request->all());
        if ($validator->hasErrors()) {
            return JsonResponse::unprocessableEntity($validator->errorsForApi()[0]);
        }

        $mobile = $validator->get('input');
        /** @var User $user */
        $user = Auth::user();
        $user->mobile = $mobile;
        $user->unVerifyMobile()->save();

        if (TemporaryCode::existsValidCode($mobile)) {
            return JsonResponse::unprocessableEntity('کد احراز هویت برای شما قبلا ارسال شده است.');
        }

        $otp   = TemporaryCode::new($mobile, UserService::userId());

        $isSent = OTPSender::send($otp, $mobile, $request->get('app_signature'));

        if (false === $isSent) {
            return JsonResponse::error('مشکلی رخ داده است لطفا مجددا تلاش کنید.');
        }

        return JsonResponse::success('کد احراز هویت به موبایل شما ارسال شد.');

    }

    public function emailUpdate(Request $request)
    {
        $validator = EmailUpdateValidator::fromRequest($request->all());
        if ($validator->hasErrors()) {
            return JsonResponse::unprocessableEntity($validator->errorsForApi()[0]);
        }

        $email = number_to_en($validator->get('input'));
        /** @var User $user */
        $user = Auth::user();
        $user->email = $email;
        $user->unVerifyEmail()->save();

        if (TemporaryCode::existsValidCode($email)) {
            return JsonResponse::unprocessableEntity('کد احراز هویت برای شما قبلا ارسال شده است.');
        }

        $otp   = TemporaryCode::new($email, UserService::userId());

        $isSent = OTPSender::send($otp, $email, $request->get('app_signature'));

        if (false === $isSent) {
            return JsonResponse::error('مشکلی رخ داده است لطفا مجددا تلاش کنید.');
        }

        return JsonResponse::success('کد احراز هویت به ایمیل شما ارسال شد.');

    }
}
