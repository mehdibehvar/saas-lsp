<?php

declare(strict_types = 1);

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

namespace App\Core\User\Http\Controllers\Authentication;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Core\User\Enums\UniqueKeyTypes;
use App\Core\User\Services\Auth\Types\UniqueKey;
use App\Core\User\Services\OTPService\Exceptions\OTPException;
use App\Core\User\Services\OTPService\OTPService;
use App\Core\User\Utilities\AuthRefererUtility;
use App\Core\User\Utilities\Verification;
use App\Core\User\Validators\Authentication\SendVerificationCodeValidator;
use App\Core\User\Validators\Authentication\VerifyVerificationCodeValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class VerificationController
{
    private const VERIFICATION_FAILED = 'فرآیند تایید حساب انجام نشد، لطفا مجدد تلاش کنید.';

    public function send(Request $request)
    {
        $validator = SendVerificationCodeValidator::validateOrFail($request->all());
        $uniqueKey = UniqueKey::normalizeUniqueKey((string) $validator->get('input'));
        if (!\in_array($uniqueKey->type, [UniqueKeyTypes::Mobile, UniqueKeyTypes::Email], true)) {
            return JsonResponse::error('شماره موبایل یا ایمیل وارد شده معتبر نمی باشد.');
        }

        $otpService = resolve(OTPService::class);
        if ($otpService->exists($uniqueKey)) {
            return JsonResponse::unprocessableEntity('کد احراز هویت برای شما قبلا ارسال شده است.');
        }

        try {
            $otpService->send(
                $uniqueKey,
                Auth::user(),
                $request->get('app_signature')
            );
        } catch (\Throwable $exception) {
            Log::error($exception->getMessage(), compact('exception'));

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
        $user               = Auth::user();
        $verificationFields = get_verification_fields();
        if ((!\in_array('email', $verificationFields, true) || $user->email_verified)
            && (!\in_array('mobile', $verificationFields, true) || $user->mobile_verified)
        ) {
            return WebResponse::redirect('dashboard');
        }

        return WebResponse::view('pages.auth.verify', compact('user'));
    }

    public function verify(Request $request)
    {
        $validator = VerifyVerificationCodeValidator::validateOrFail($request->all());

        /** @var User $user */
        $user      = Auth::user();
        $data      = $validator->only(['input', 'otp']);
        $uniqueKey = UniqueKey::normalizeUniqueKey($data['input']);

        try {
            resolve(OTPService::class)
                ->validateOrFail($uniqueKey, $data['otp'])
            ;
            Verification::verifyUserInput($user, $uniqueKey);
        } catch (OTPException $e) {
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
