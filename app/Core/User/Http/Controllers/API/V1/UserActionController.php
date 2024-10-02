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
use App\Core\User\Services\OTPService\Exceptions\OTPException;
use App\Core\User\Services\OTPService\OTPService;
use App\Core\User\Utilities\Verification;
use App\Core\User\Validators\API\UpdateMobileNumberValidator;
use App\Core\User\Validators\API\UpdateUserValidator;
use App\Core\User\Validators\API\VerifyCodeForUpdatingMobileNumberValidator;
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

    //    public function uploadResumeBanner(Request $request)
    //    {
    //        $validator = UploadResumeValidator::validateOrFail($request->all());
    //        $user      = UserService::user();
    //
    //        $attachment = null;
    //        if ($validator->get('attachment_id')) {
    //            $attachment = Attachment::query()->find($validator->get('attachment_id'));
    //        }
    //
    //        $fileData   = json_decode($validator->get('file'), true);
    //        $attachment = Attachment::createOrUpdate($fileData, $validator->get('title'), $attachment);
    //
    //        if (!$validator->get('attachment_id')) {
    //            $user->attachments()->save($attachment);
    //        }
    //        $user->addResumeBanner($attachment)->save();
    //
    //        return JsonResponse::success('ذخیره شد');
    //    }

    //    public function uploadProfileImage(Request $request)
    //    {
    //        $validator = UploadProfileImageValidator::validateOrFail($request->all());
    //        $user      = UserService::user();
    //
    //        $attachment = null;
    //        if ($validator->get('attachment_id')) {
    //            $attachment = Attachment::query()->find($validator->get('attachment_id'));
    //        }
    //
    //        $fileData   = json_decode($validator->get('file'), true);
    //        $attachment = Attachment::createOrUpdate($fileData, $validator->get('title'), $attachment);
    //
    //        if (!$validator->get('attachment_id')) {
    //            $user->attachments()->save($attachment);
    //        }
    //        $user->addProfileImage($attachment)->save();
    //
    //        return JsonResponse::success('ذخیره شد');
    //    }

    public function sendOtpForMobileNumber(Request $request)
    {
        // If this condition is not checked, in case the mobile value is null, it will be changed to an empty string value
        if ($request->has('mobile')) {
            $request->merge([
                'mobile' => str_replace('+98', '0', $request->get('mobile')),
            ]);
        }
        $validator  = UpdateMobileNumberValidator::validateOrFail($request->all());
        $input      = $validator->get('input');
        $otpService = resolve(OTPService::class);
        if ($otpService->exists($input)) {
            return JsonResponse::unprocessableEntity('کد احراز هویت برای شما قبلا ارسال شده است.');
        }

        try {
            $otpService->send(
                $input,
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
        $validator = VerifyCodeForUpdatingMobileNumberValidator::validateOrFail($request->all());

        /** @var User $user */
        $user = Auth::user();
        $data = $validator->only(['input', 'otp']);

        try {
            resolve(OTPService::class)
                ->validateOrFail($data['input'], $data['otp'])
            ;
            Verification::verifyUserInput($user, $data['input']);
            $user->update([
                'mobile' => $data['input'],
            ]);
        } catch (OTPException $e) {
            return JsonResponse::unprocessableEntity($e->getMessage());
        }

        return JsonResponse::success('تایید شد.');
    }
}
