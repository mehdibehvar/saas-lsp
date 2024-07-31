<?php

declare (strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\Authentication\Http\Controllers;

use App\Core\Authentication\AuthService\Exceptions\AuthExceptions;
use App\Core\Authentication\Entities\TemporaryCode;
use App\Core\Authentication\Utilities\AuthRefererUtility;
use App\Core\Authentication\Utilities\OTPSender;
use App\Core\Authentication\Utilities\Verification;
use App\Core\Authentication\Validators\SendVerificationCodeValidator;
use App\Core\Authentication\Validators\VerifyVerificationCodeValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\General\Utilities\StringUtility;
use App\Core\User\Entities\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class VerificationController
{
    private const VERIFICATION_FAILED = 'فرآیند تایید حساب انجام نشد، لطفا مجدد تلاش کنید.';

    public function send(Request $request)
    {
        if (!is_null($request->get('input'))) {
            $request['input'] = number_to_en(trim($request->get('input')));
            $mobile           = StringUtility::transformMobile($request['input']);
            if (is_valid_mobile($mobile)) {
                $request['input'] = $mobile;
            }
        }

        $validator = SendVerificationCodeValidator::validateOrFail($request->all());
        $input     = (string) $validator->get('input');

        if (!is_valid_mobile($input) && !is_valid_email($input)) {
            return JsonResponse::error('شماره موبایل یا ایمیل وارد شده معتبر نمی باشد.');
        }

        if (TemporaryCode::existsValidCode($input)) {
            return JsonResponse::unprocessableEntity('کد احراز هویت برای شما قبلا ارسال شده است.');
        }
        $otp = TemporaryCode::new($input, Auth::id());

        $isSent = OTPSender::send($otp, $input, $request->get('app_signature'));

        if (false === $isSent) {
            return JsonResponse::error('مشکلی رخ داده است لطفا مجددا تلاش کنید.');
        }

        return JsonResponse::success('کد احراز هویت ارسال شد.');
    }

    public function form(Request $request)
    {
        AuthRefererUtility::setReferer(
            $request->get('refer', $request->header('referer'))
        );

        /** @var User $user */
        $user = Auth::user();
        $verificationFields = get_verification_fields();
        if (
            (!in_array('email', $verificationFields) || $user->email_verified) &&
            (!in_array('mobile', $verificationFields) || $user->mobile_verified)
        ) {
            return WebResponse::redirect('dashboard');
        }

        return WebResponse::view('pages.auth.verify', compact('user'));
    }

    public function verify(Request $request)
    {
        $mobile = $request->get('input');
        if (!is_null($mobile)) {
            $mobile = StringUtility::transformMobile($mobile);
            if (is_valid_mobile($mobile)) {
                $request['input'] = $mobile;
            }
        }

        $request['otp'] = number_to_en($request->get('otp'));
        $validator = VerifyVerificationCodeValidator::fromRequest($request->all());
        if ($validator->hasErrors()) {
            return JsonResponse::unprocessableEntity($validator->errorsForApi()[0]);
        }

        /** @var User $user*/
        $user = Auth::user();
        $data = $validator->only(['input', 'otp']);

        try {
            TemporaryCode::verify($data);
            Verification::verifyUserInput($user, $data['input']);
        } catch (AuthExceptions $e) {
            return JsonResponse::unprocessableEntity($e->getMessage());
        } catch (\Throwable $e) {
            Log::error($e->getMessage(), debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS));

            return JsonResponse::error(self::VERIFICATION_FAILED);
        }

        return JsonResponse::success(
            'تایید شد.',
            [
                'backUrl' => AuthRefererUtility::getBackUrl(),
            ]
        );
    }
}
