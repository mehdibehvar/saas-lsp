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

namespace App\Core\User\Services\Auth\Contracts;

use App\Core\User\Entities\User;
use App\Core\User\Events\UserRegistered;
use App\Core\User\Services\AccessTokenService;
use App\Core\User\Services\Auth\AuthUtilities;
use App\Core\User\Services\Auth\Types\Authed;
use App\Core\User\Services\Auth\Types\AuthException;
use App\Core\User\Services\Auth\Types\AuthToken;
use App\Core\User\Services\OTPService\OTPService;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Position;
use App\Modules\HR\Shared\Enums\EmployeeContractType;
use App\Modules\HR\Shared\Enums\EmployeeStatus;
use App\Modules\HR\Shared\Services\EmployeeService;
use Illuminate\Contracts\Auth\Guard;
use Illuminate\Contracts\Auth\StatefulGuard;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

abstract class AuthProviderAbstract
{
    protected Guard|StatefulGuard $author;

    public function __construct(
        protected string $uniqueKey,
        protected AccessTokenService $accessToken,
        protected OTPService $otpService,
        protected Request $request,
    ) {
        $this->author = Auth::guard(AuthConfig::$authGuard);
    }

    public function findUser(string $input): ?User
    {
        return User::query()
            ->where(static function (Builder $query) use ($input): void {
                $query
                    ->where('mobile', $input)
                    ->orWhere('email', $input)
                    ->orWhere('username', $input)
                    ->orWhere('national_code', $input)
                ;
            })
            ->first()
        ;
    }

    public function logout(?string $token = null): bool
    {
        if (!$this->author->check()) {
            return false;
        }

        if (null !== $token) {
            $this->accessToken->withAccessToken(
                $this->author->user(),
                $token
            );
        }

        // logout current access token
        $this->accessToken->logout(
            $this->author->user()
        );
        if (AuthUtilities::hasWebRoute() && $this->request->session()) {
            $this->request->session()->invalidate();
        }

        return true;
    }

    public function resetPassword(
        User $user,
        string $code,
        string $pass,
        string $repeatPass
    ): Authed {
        if (false === $this->otpService->check($this->uniqueKey, $code)) {
            return $this->failedResponse(
                trans('user::error-messages.invalid_otp_message')
            );
        }

        if ($pass !== $repeatPass) {
            return $this->failedResponse(
                trans('user::error-messages.invalid_reset_password')
            );
        }

        $this->changeUserPassword($user, $pass);
        $this->userVerifications($user);

        return $this->successResponse(
            $user,
            trans('user::success-messages.password_reset')
        );
    }

    public function sendCode(?User $user = null): void
    {
        $this->otpService->send($this->uniqueKey, $user);
    }

    public function register(User $newUser): Authed
    {
        $user = $this->findUser($this->uniqueKey);
        if (null !== $user) {
            return $this->failedResponse(
                trans('user::error-messages.duplicate_register')
            );
        }

        $newUser->save();
        $user = $newUser;
        event(new UserRegistered($user));
        $this->assignPositionPermissions($user);

        return $this->successResponse($user, null, true);
    }

    protected function changeUserPassword(User $user, string $newPass): void
    {
        $user->password = Hash::make($newPass);
        $user->save();
    }

    protected function loginUser(User $user): AuthToken
    {
        $loginLimitationCount = $this->accessToken->getLoginLimitationCount();
        if ($this->accessToken->isLoginLimitExceeded(
            $user,
            $loginLimitationCount,
            $this->request->get('fingerprint')
        )) {
            throw new AuthException(
                trans(
                    'user::error-messages.login_limit_exceeded',
                    compact('loginLimitationCount')
                )
            );
        }

        $token = $user->createToken(
            config('sanctum.token_name'),
            $this->request->ip(),
            $this->request->get('fingerprint'),
            $this->request->header('user-agent'),
        );

        Auth::login($user);
        $this->updateLastLoginUser($user);

        return new AuthToken(
            token: $token->plainTextToken,
            type : 'Brearer'
        );
    }

    protected function userVerifications(User &$user): User
    {
        switch (AuthUtilities::keyType($this->uniqueKey)) {
            case 'mobile':
                if (!$user->mobile_verified) {
                    $user = $user->verifyMobile();
                    $user->save();
                }

                break;

            case 'email':
                if (!$user->email_verified) {
                    $user = $user->verifyEmail();
                    $user->save();
                }

                break;
        }

        return $user;
    }

    // TODO: refactor after ReDevelop! position and permission system
    protected function assignPositionPermissions(User $user): self
    {
        // TODO: this module must not lock to Employee! AND HR
        $defaultPosition = Position::query()
            ->where('name_en', '=', 'user') // TODO: hardcode position name!
            ->first()
        ;

        Employee::query()
            ->firstOrCreate(
                [
                    'user_id' => $user->id,
                ],
                [
                    'full_name'     => $user->real_name ?? 'نامشخص',
                    'user_id'       => $user->id,
                    'salary'        => 0,
                    'contract_type' => EmployeeContractType::FullTime->value,
                    'status'        => EmployeeStatus::Hired->value,
                    'position_id'   => $defaultPosition->id,
                ]
            )
        ;

        (new EmployeeService($user))->assignPermissions($defaultPosition->id);

        return $this;
    }

    protected function registerUser(
        ?string $password = null
    ): User {
        $user = new User();

        $keyType          = AuthUtilities::keyType($this->uniqueKey);
        $user->{$keyType} = $this->uniqueKey;

        if (null !== $password) {
            $user->password = Hash::make($password);
        }

        $user->save();

        event(new UserRegistered($user));

        return $user;
    }

    protected function successResponse(
        User $user,
        ?string $message = null,
        bool $isRegistered = false,
    ): Authed {
        $message ??= trans('user::success-messages.welcome_message');
        $response       = new Authed();
        $response->user = $user;

        try {
            $response->token = $this->loginUser($user);
        } catch (AuthException $exception) {
            return $this->failedResponse($exception->getMessage());
        }
        $response->success      = true;
        $response->message      = $message;
        $response->isRegistered = $isRegistered;

        return $response;
    }

    protected function changePasswordResponse(User $user): Authed
    {
        $response        = new Authed();
        $response->user  = $user;
        $response->token = new AuthToken(
            token: AuthUtilities::getBearerToken(),
            type : 'Brearer'
        );
        $response->success = true;
        $response->message = trans('user::success-messages.password_changed');

        return $response;
    }

    protected function failedResponse(string $message): Authed
    {
        $response          = new Authed();
        $response->message = $message;
        $response->success = false;

        return $response;
    }

    private function updateLastLoginUser(User $user): void
    {
        $user->last_login_at = now();
        $user->save();
    }
}
