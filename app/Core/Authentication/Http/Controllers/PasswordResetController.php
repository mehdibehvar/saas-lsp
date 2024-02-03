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

namespace App\Core\Authentication\Http\Controllers;

use App\Core\Authentication\AuthService\AuthManager;
use App\Core\Authentication\AuthService\Exceptions\AuthExceptions;
use App\Core\Authentication\Validators\ResetPasswordValidator;
use App\Core\Authentication\Validators\VerifyVerificationCodeValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PasswordResetController
{
    public function requestForm()
    {
        return WebResponse::view('pages.auth.reset');
    }

    public function verifyRequest(Request $request)
    {
        $validator = VerifyVerificationCodeValidator::fromRequest($request->all());
        if ($validator->hasErrors()) {
            return JsonResponse::unprocessableEntity($validator->errorsForApi()[0]);
        }

        $data = $validator->only(['input', 'otp']);

        try {
            $response = AuthManager::otpProvider()->login($data);
            $response->user()->allowToPasswordReset()->save();
        } catch (AuthExceptions $e) {
            return JsonResponse::unprocessableEntity($e->getMessage());
        }

        return JsonResponse::success('تایید شد.', [
            'token' => $response->userToken(),
        ]);
    }

    public function resetForm()
    {
        /** @var User $user */
        $user = UserService::user();
        if (!$user->canResetPassword()) {
            return WebResponse::redirect('dashboard');
        }

        return WebResponse::view('pages.auth.password-reset-form');
    }

    public function reset(Request $request)
    {
        /** @var User $user */
        $user = UserService::user();
        if (!$user->canResetPassword()) {
            return JsonResponse::unprocessableEntity('شما دسترسی لازم را ندارید.');
        }

        $validator = ResetPasswordValidator::fromRequest($request->all());
        if ($validator->hasErrors()) {
            return JsonResponse::unprocessableEntity($validator->errorsForApi()[0]);
        }

        try {
            $user->password = Hash::make($validator->get('password'));
            $user->disallowToPasswordReset()->save();
        } catch (\Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        return JsonResponse::success('رمزعبور بروزرسانی شد');
    }
}
