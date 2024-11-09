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

namespace App\Core\User\Http\Controllers\API\V1;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\User\Entities\User;
use App\Core\User\Services\Auth\Types\UniqueKey;
use App\Core\User\Services\OTPService\Exceptions\OTPException;
use App\Core\User\Services\OTPService\OTPService;
use App\Core\User\Utilities\Verification;
use App\Core\User\Validators\API\MobileVerificationCodeValidator;
use App\Core\User\Validators\API\UpdateMobileNumberValidator;
use App\Core\User\Validators\API\UpdateUserValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class UserActionController
{
    public function update(Request $request)
    {
        $validator = UpdateUserValidator::validateOrFail($request->all());

        /** @var User $user */
        $user               = Auth::user();
        $user->real_name    = $validator->get('real_name');
        $user->display_name = $validator->get('display_name');
        $user->username     = $validator->get('username');
        $user->gender       = $validator->get('gender');
        $user->birth_date   = $validator->get('birth_date');
        $user->updateDescription($validator->get('description'));
        if (!$user->save()) {
            return JsonResponse::unprocessableEntity('لطفا دوباره تلاش کنید');
        }

        return JsonResponse::success('اطلاعات کابر بروزرسانی شد');
    }

    public function sendOtpForMobileNumber(Request $request)
    {
        // If this condition is not checked,
        // in case the mobile value is null,
        // it will be changed to an empty string value
        if ($request->has('mobile')) {
            $request->merge([
                'mobile' => str_replace('+98', '0', $request->get('mobile')),
            ]);
        }
        $validator  = UpdateMobileNumberValidator::validateOrFail($request->all());
        $uniqueKey  = UniqueKey::normalizeUniqueKey((string) $validator->get('input'));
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

        return JsonResponse::success('کد احراز هویت برای شما ارسال گردید');
    }

    public function verifyCodeForUpdatingMobileNumber(Request $request)
    {
        $validator = MobileVerificationCodeValidator::validateOrFail($request->all());

        /** @var User $user */
        $user      = Auth::user();
        $data      = $validator->only(['input', 'otp']);
        $uniqueKey = UniqueKey::normalizeUniqueKey((string) $validator->get('input'));

        try {
            resolve(OTPService::class)
                ->validateOrFail($uniqueKey, $data['otp'])
            ;
            Verification::verifyUserInput($user, $uniqueKey);
            $user->update([
                'mobile' => $uniqueKey->value,
            ]);
        } catch (OTPException $e) {
            return JsonResponse::unprocessableEntity($e->getMessage());
        }

        return JsonResponse::success('تایید شد.');
    }
}
