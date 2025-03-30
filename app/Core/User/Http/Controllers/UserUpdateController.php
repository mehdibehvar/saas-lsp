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

namespace App\Core\User\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Utilities\StringUtility;
use App\Core\User\Entities\User;
use App\Core\User\Http\Requests\Web\UpdateUserInfoDirectlyRequest;
use App\Core\User\Http\Requests\Web\UpdateUserInfoRequest;
use App\Core\User\Repositories\JobRepository;
use App\Core\User\Validators\API\UpdateMobileNumberValidator;
use App\Core\User\Validators\UpdatePasswordDirectlyValidator;
use App\Core\User\Validators\UpdatePasswordValidator;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class UserUpdateController extends Controller
{
    public function updatePassword(Request $request)
    {
        $validator = UpdatePasswordValidator::fromRequest($request->all());
        if ($validator->hasErrors() || $validator->hasCustomError()) {
            return JsonResponse::unprocessableEntity($validator->errorsForApi()[0]);
        }

        try {
            $currentUser           = Auth::user();
            $currentUser->password = $validator->get('password');
            $currentUser->save();
        } catch (\Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        return JsonResponse::success('رمزعبور بروزرسانی شد');
    }

    public function updateInfo(UpdateUserInfoRequest $request)
    {
        $currentUser = Auth::user();

        try {
            $currentUser->update($request->validated());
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

            $meta                    = $currentUser->meta;
            $meta['mobile_verified'] = false;
            $currentUser->mobile     = StringUtility::transformMobile($validator->get('input'));
            $currentUser->meta       = $meta;
            $currentUser->save();
        } catch (\Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        return JsonResponse::success('شماره موبایل بروزرسانی شد');
    }

    public function updatePasswordDirectly(Request $request)
    {
        $validator = UpdatePasswordDirectlyValidator::validateOrFail($request->all());

        $user = User::query()
            ->find($validator->get('user_id'))
        ;

        if ($user->hasPosition('platform_owner')) {
            return JsonResponse::badRequest('امکان تغییر رمز عبور این کاربر وجود ندارد');
        }

        $user->password = $validator->get('password');
        $user->save();

        return JsonResponse::success('بروزرسانی شد');
    }

    public function updateInfoDirectly(UpdateUserInfoDirectlyRequest $request, User $user)
    {
        if ($user->hasPosition('platform_owner')) {
            return JsonResponse::badRequest('امکان تغییر اطلاعات این کاربر وجود ندارد');
        }

        try {
            $job = $request->get('job_id');
            $jobId = is_numeric($job) || is_null($job)
                ? $job
                : resolve(JobRepository::class)
                    ->create(
                        [
                            'creator_id' => $request->user()->id,
                            'title' => $job,
                        ]
                    )->id;
            $meta = $request->get('meta');
            $meta['mobile_verified'] = $request->has('mobile_verified')
                || ($user->meta['mobile_verified'] ?? false);
            $meta['email_verified'] = $request->has('email_verified')
                || ($user->meta['email_verified'] ?? false);
            $user->update([
                'display_name' => $request->get('display_name'),
                'real_name' => $request->get('real_name'),
                'email' => $request->get('email'),
                'mobile' => $request->get('mobile'),
                'job_id' => $jobId,
                'persona_id' => $request->get('persona_id'),
                'city' => $request->get('city'),
                'meta' => $meta,
            ]);
        } catch (\Throwable $exception) {
            Log::error($exception->getMessage(), compact('exception'));

            return JsonResponse::error(
                'ذخیره سازی اطلاعات با مشکل مواجه شده است، لطفا با تیم پشتیبان تماس بگیرید.'
            );
        }

        return JsonResponse::success('اطلاعات کاربر با موفقیت بروزرسانی شد');
    }
}
