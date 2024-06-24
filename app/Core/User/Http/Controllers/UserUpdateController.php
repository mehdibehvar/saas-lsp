<?php

declare(strict_types=1);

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

namespace App\Core\User\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Utilities\StringUtility;
use App\Core\User\Entities\User;
use App\Core\User\Validators\API\UpdateMobileNumberValidator;
use App\Core\User\Validators\UpdateEmailDirectlyValidator;
use App\Core\User\Validators\UpdateMobileDirectlyValidator;
use App\Core\User\Validators\UpdatePasswordDirectlyValidator;
use App\Core\User\Validators\UpdatePasswordValidator;
use App\Core\User\Validators\UpdateUserInfoValidator;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserUpdateController extends Controller
{
    public function updatePassword(Request $request)
    {
        $validator = UpdatePasswordValidator::fromRequest($request->all());
        if ($validator->hasErrors() || $validator->hasCustomError()) {
            return JsonResponse::unprocessableEntity($validator->errorsForApi()[0]);
        }

        try {
            $currentUser = Auth::user();
            $currentUser->password = Hash::make($validator->get('password'));
            $currentUser->save();
        } catch (\Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        return JsonResponse::success('رمزعبور بروزرسانی شد');
    }

    public function updateInfo(Request $request)
    {
        $validator = UpdateUserInfoValidator::validateOrFail($request->all());
        $currentUser = Auth::user();

        try {
            $currentUser->update([
                'real_name' => $validator->get('real_name'),
                'display_name' => $validator->get('display_name'),
            ]);
        } catch (\Exception $exception) {
            return JsonResponse::badRequest($exception->getMessage());
        }

        return JsonResponse::success('ذخیره شد');
    }

    public function updateMobile(Request $request)
    {
        $validator = UpdateMobileNumberValidator::fromRequest($request->all());
        if ($validator->hasErrors()) {
            return JsonResponse::unprocessableEntity($validator->errorsForApi()[0]);
        }

        try {
            $currentUser = Auth::user();

            $meta = $currentUser->meta;
            $meta['mobile_verified'] = false;
            $currentUser->mobile = StringUtility::transformMobile($validator->get('input'));
            $currentUser->meta = $meta;
            $currentUser->save();
        } catch (\Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        return JsonResponse::success('شماره موبایل بروزرسانی شد');
    }

    public function updateMobileDirectly(Request $request)
    {
        if ($request->has('mobile')) {
            $request->merge([
                'mobile' => StringUtility::transformMobile($request->get('mobile')),
            ]);
        }
        $validator = UpdateMobileDirectlyValidator::validateOrFail($request->all());

        $user = User::query()
            ->find($validator->get('user_id'));

        if ($user->hasPosition('platform_owner')) {
            return JsonResponse::badRequest('امکان تغییر شماره موبایل این کاربر وجود ندارد');
        }

        $user->mobile = $validator->get('mobile');
        $user->verifyMobile();
        $user->save();

        return JsonResponse::success('بروزرسانی شد');
    }

    public function updatePasswordDirectly(Request $request)
    {
        $validator = UpdatePasswordDirectlyValidator::validateOrFail($request->all());

        $user = User::query()
            ->find($validator->get('user_id'));

        if ($user->hasPosition('platform_owner')) {
            return JsonResponse::badRequest('امکان تغییر رمز عبور این کاربر وجود ندارد');
        }

        $user->password = Hash::make($validator->get('password'));
        $user->save();

        return JsonResponse::success('بروزرسانی شد');
    }

    public function updateEmailDirectly(Request $request)
    {
        $validator = UpdateEmailDirectlyValidator::validateOrFail($request->all());

        $user = User::query()
            ->find($validator->get('user_id'));

        if ($user->hasPosition('platform_owner')) {
            return JsonResponse::badRequest('امکان تغییر ایمیل این کاربر وجود ندارد');
        }

        $user->email = $validator->get('email');
        $user->verifyEmail();
        $user->save();

        return JsonResponse::success('بروزرسانی شد');
    }

    public function updateVerificationInfo(Request $request)
    {
        $user = User::query()
            ->find($request->get('user_id'));

        if ($request->has('mobile_verified')) {
            $user->verifyMobile();
        }

        if ($request->has('email_verified')) {
            $user->verifyEmail();
        }

        $user->save();

        return JsonResponse::success('ذخیره شد');
    }

    public function updateNameDirectly(Request $request)
    {
        $user = User::query()
            ->find($request->get('user_id'));

        if ($request->has('real_name')) {
            $user->real_name = $request->get('real_name');
        }

        if ($request->has('display_name')) {
            $user->display_name = $request->get('display_name');
        }

        $user->save();

        return JsonResponse::success('ذخیره شد');
    }
}
