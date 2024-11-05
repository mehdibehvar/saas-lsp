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
use App\Core\User\Entities\User;
use App\Core\User\Services\Auth\Types\UniqueKey;
use App\Core\User\Services\OTPService\OTPService;
use App\Core\User\Validators\Authentication\EmailUpdateValidator;
use App\Core\User\Validators\Authentication\MobileUpdateValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class UserInformationController
{
    public function mobileUpdate(Request $request)
    {
        // If this condition is not checked,
        // in case the mobile value is null,
        // it will be changed to an empty string value
        if ($request->has('input')) {
            $request->merge([
                'mobile' => str_replace('+98', '0', number_to_en($request->get('input'))),
            ]);
        }
        $validator = MobileUpdateValidator::fromRequest($request->all());
        if ($validator->hasErrors()) {
            return JsonResponse::unprocessableEntity($validator->errorsForApi()[0]);
        }

        $uniqueKey = UniqueKey::normalizeUniqueKey($validator->get('input'));

        /** @var User $user */
        $user                            = Auth::user();
        $user->{$uniqueKey->type->value} = $uniqueKey->value;
        $user->unVerifyMobile()->save();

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
        $user        = Auth::user();
        $user->email = $email;
        $user->unVerifyEmail()->save();

        $otpService = resolve(OTPService::class);
        if ($otpService->exists($email)) {
            return JsonResponse::unprocessableEntity('کد احراز هویت برای شما قبلا ارسال شده است.');
        }

        try {
            $otpService->send(
                $email,
                Auth::user(),
                $request->get('app_signature')
            );
        } catch (\Throwable $exception) {
            Log::error($exception->getMessage(), compact('exception'));

            return JsonResponse::error('مشکلی رخ داده است لطفا مجددا تلاش کنید.');
        }

        return JsonResponse::success('کد احراز هویت به ایمیل شما ارسال شد.');
    }
}
