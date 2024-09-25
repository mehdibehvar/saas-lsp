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

namespace App\Core\User\Http\Controllers\API;

use App\Core\User\Criteria\UserUniqueAuthKey;
use App\Core\User\Entities\User;
use App\Core\User\Http\Transformers\V3\Client\AuthTransformer;
use App\Core\User\Repositories\UserRepository;
use App\Core\User\Services\Auth\AuthService;
use App\Core\User\Services\Auth\AuthSetting;
use App\Core\User\Services\Auth\AuthUtilities;
use App\Core\User\Services\Auth\Contracts\AuthConfig;
use App\Core\User\Services\Auth\Types\AuthException;
use App\Core\User\Services\Auth\Types\AuthType;
use App\Core\User\Services\Auth\Validators\ChangePasswordRequest;
use App\Core\User\Services\Auth\Validators\CodeRequest;
use App\Core\User\Services\Auth\Validators\LoginRequest;
use App\Core\User\Services\Auth\Validators\OnboardingRequest;
use App\Core\User\Services\Auth\Validators\RegisterRequest;
use App\Core\User\Services\Auth\Validators\ResetPasswordRequest;
use App\Core\User\Services\Onboarding\OnboardingService;
use App\Http\Controllers\BaseController;
use ElfSundae\Laravel\Hashid\Facades\Hashid;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Prettus\Repository\Exceptions\RepositoryException;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

class BaseAuthAPIController extends BaseController
{
    public function __construct(
        UserRepository $userRepository,
        AuthTransformer $authTransformer,
    ) {
        parent::__construct($userRepository, $authTransformer);
    }

    public function authSetting()
    {
        $setting = AuthSetting::getInstance();

        return $this->response->success($setting->settings);
    }

    /**
     * @throws AuthException
     * @throws RepositoryException
     */
    public function sendToken(CodeRequest $request)
    {
        $uniqueKey = $request->get('unique_key');
        $this->repository->pushCriteria(
            new UserUniqueAuthKey($uniqueKey)
        );
        $authService = new AuthService($uniqueKey);
        $channel     = $authService->getNotificationChannel();
        $authService->sendCode(Auth::user());

        return $this->response->success(
            [
                'send' => $channel->value,
                // TODO: after refactor OTPSender should remove uniquid
                'track_code' => Hashid::driver('hashids')->encode(uniqid()),
            ],
            trans("user::success-messages.channel_messages.{$channel->value}")
        );
    }

    /**
     * @throws AuthException
     */
    public function auth(LoginRequest $request)
    {
        $type = AuthUtilities::authTypeFromRequest(
            $request->get('auth_type')
        );
        $authService = new AuthService(
            $request->get('unique_key'),
            $type
        );
        $authed = $authService->auth(
            $request->get('password')
        );

        if (!$authed->success) {
            return $this->response->unprocessableEntity(
                $authed->message
            );
        }

        return $this->response->success(
            $this->transformer->transformOne($authed)->toArray(),
            $authed->message
        );
    }

    /**
     * @throws AuthException
     */
    public function login(LoginRequest $request)
    {
        $type = AuthUtilities::authTypeFromRequest(
            $request->get('auth_type')
        );
        $authService = new AuthService(
            $request->get('unique_key'),
            $type
        );
        $authed = $authService->login(
            $request->get('password')
        );

        if (!$authed->success) {
            return $this->response->unprocessableEntity(
                $authed->message
            );
        }

        return $this->response->success(
            $this->transformer->transformOne($authed)->toArray(),
            $authed->message
        );
    }

    public function logout(Request $request)
    {
        $authService = new AuthService(
            '',
            AuthType::OTP
        ); // type is not important!
        $result = $authService->logout(
            $request->get('authorization')
        );

        if ($result) {
            return $this->response->success(
                [],
                'خدانگهدارتان'
            );
        }

        return $this->response->failed(
            'کاربری برای خروج وجود ندارد!',
            SymfonyResponse::HTTP_NOT_MODIFIED
        );
    }

    /**
     * @throws AuthException
     */
    public function register(RegisterRequest $request)
    {
        $type = AuthUtilities::authTypeFromRequest(
            $request->get('auth_type')
        );
        $authService = new AuthService(
            $request->get('unique_key'),
            $type
        );
        $user   = User::new($request->all());
        $authed = $authService->register(
            $user,
            $request->get('password')
        );

        if (!$authed->success) {
            return $this->response->unprocessableEntity(
                $authed->message
            );
        }

        return $this->response->success(
            $this->transformer->transformOne($authed)->toArray(),
            $authed->message
        );
    }

    /**
     * @throws AuthException
     */
    public function changePassword(ChangePasswordRequest $request)
    {
        $authService = new AuthService(
            $request->get('unique_key'),
            AuthType::OTP
        );

        $authed = $authService->changePassword(
            Auth::guard(AuthConfig::$authGuard)->user(),
            $request->get('password'),
            $request->get('new_password'),
        );

        if (!$authed->success) {
            return $this->response->unprocessableEntity(
                $authed->message
            );
        }

        return $this->response->success(
            $this->transformer->transformOne($authed)->toArray(),
            $authed->message
        );
    }

    /**
     * @throws AuthException
     * @throws RepositoryException
     */
    public function resetPassword(ResetPasswordRequest $request)
    {
        $authService = new AuthService(
            $request->get('unique_key'),
            AuthType::OTP
        );

        $this->repository->pushCriteria(
            new UserUniqueAuthKey($request->get('unique_key'))
        );

        $authed = $authService->resetPassword(
            user: $this->repository->first(),
            code: number_to_en($request->get('code')),
            pass: $request->get('password'),
            repeatPassword: $request->get('repeat_password'),
        );

        if (!$authed->success) {
            return $this->response->unprocessableEntity(
                $authed->message
            );
        }

        return $this->response->success(
            $this->transformer->transformOne($authed)->toArray(),
            $authed->message
        );
    }

    public function onboarding(OnboardingRequest $request)
    {
        $result = resolve(OnboardingService::class)
            ->handleOnboarding($request, Auth::guard('sanctum')->user())
        ;

        if (!$result->success) {
            return $this->response->failed(
                $result->message,
                $result->status
            );
        }

        return $this->response->success(
            $result->data,
            $result->message
        );
    }

    public function checkExists(Request $request)
    {
        $key = $request->get('unique_key');
        $key = strip_tags(html_anti_xss(trim($key)));

        $this->repository->pushCriteria(
            new UserUniqueAuthKey($key)
        );
        $exists = null !== $this->repository->first();

        return $this->response->success(
            $this->transformer
                ->transformOne(compact('exists'))
                ->toArray()
        );
    }
}
