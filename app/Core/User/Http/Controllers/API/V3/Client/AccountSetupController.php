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

namespace App\Core\User\Http\Controllers\API\V3\Client;

use App\Core\User\Criteria\UserUniqueAuthKey;
use App\Core\User\Http\Transformers\V3\Client\AuthTransformer;
use App\Core\User\Repositories\UserRepository;
use App\Core\User\Services\Auth\AuthService;
use App\Core\User\Services\Auth\AuthUtilities;
use App\Core\User\Services\Auth\Contracts\AuthConfig;
use App\Core\User\Services\Auth\Types\AuthException;
use App\Core\User\Services\Auth\Types\UniqueKey;
use App\Core\User\Services\Auth\Validators\ChangePasswordRequest;
use App\Core\User\Services\Auth\Validators\OnboardingRequest;
use App\Core\User\Services\Auth\Validators\ResetPasswordRequest;
use App\Core\User\Services\Onboarding\OnboardingService;
use App\Http\Controllers\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AccountSetupController extends BaseController
{
    public function __construct(
        UserRepository $userRepository,
        AuthTransformer $authTransformer,
    ) {
        parent::__construct($userRepository, $authTransformer);
    }

    /**
     * @throws AuthException
     */
    public function changePassword(ChangePasswordRequest $request)
    {
        $authService = new AuthService(
            UniqueKey::normalizeUniqueKey(
                $request->get('unique_key')
            ),
            AuthUtilities::authTypeFromRequest(
                $request->get('auth_type')
            )
        );

        $authed = $authService->changePassword(
            Auth::guard(AuthConfig::$authGuard)->user(),
            (string) $request->get('password'),
            (string) $request->get('new_password'),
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
    public function resetPassword(ResetPasswordRequest $request)
    {
        $uniqueKey = UniqueKey::normalizeUniqueKey(
            $request->get('unique_key')
        );
        $authService = new AuthService($uniqueKey);
        $user        = $this->repository
            ->pushCriteria(
                new UserUniqueAuthKey($uniqueKey)
            )
            ->first()
        ;

        if (null === $user) {
            return $this->response->unprocessableEntity(
                trans('user::error-messages.user_not_found')
            );
        }

        $authed = $authService->resetPassword(
            user          : $user,
            code          : number_to_en($request->get('code')),
            pass          : (string) $request->get('password'),
            repeatPassword: (string) $request->get('repeat_password'),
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
        $uniqueKey = UniqueKey::normalizeUniqueKey(
            $request->get('unique_key')
        );
        $this->repository->pushCriteria(
            new UserUniqueAuthKey($uniqueKey)
        );
        $exists = null !== $this->repository->first();

        return $this->response->success(
            $this->transformer
                ->transformOne(compact('exists'))
                ->toArray()
        );
    }
}
