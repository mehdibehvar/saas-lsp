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

namespace App\Services\AccessVerifier\Verifiers\Panel;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Facades\UserService;
use App\Modules\HR\Shared\Utilities\EmployeePositionUtility;
use App\Services\AccessVerifier\Contracts\BaseVerifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class UserAccessVerifier extends BaseVerifier
{
    private array $userAccessRoutes = [
        // It is used when the administrator wants to log out of another person's account
        'core.user.login-as-yourself',
        'core.user.update-info',
        'core.user.update-password',
        'core.user.update-mobile',
        // Dashboard
        'dashboard',
        'redirect.dashboard',
        'dashboard.screen',
        'dashboard.pin',
        'dashboard.widget',
        // Enrollment
        'me.enrollment.list',
        // User profile
        'me.profile',
        // Courses
        'course.chapters',
        'course.chapter',
        'course.start',
        'course.item',
        'course.resume',
        'course.complete-item',
        // Support routes
        'support.topic.list',
        'support.topic.store',
        'support.topic.screen',
        'support.topic.like',
        'support.topic.reply',
        'support.topic.reply.update',
        'support.topic.reply.like',
        // OKB Routes
        'okb.topic.list',
        'okb.topic.store',
        'okb.topic.screen',
        'okb.topic.like',
        'okb.topic.reply',
        'okb.topic.reply.update',
        'okb.topic.reply.like',
    ];

    public function __construct(
        private ?string $guard = null
    ) {
    }

    public function verify(Request $request): AccessResponse
    {
        if (setting('user_have_access_to_panel', false)
            && $this->isRequestIn($request, $this->userAccessRoutes)
            && $this->isCurrentUserAnSimpleUser()
        ) {
            return AccessResponse::allow();
        }

        return $this->next($request);
    }

    private function isCurrentUserAnSimpleUser(): bool
    {
        $user               = UserService::user($this->guard);
        $isUserAnSimpleUser = Cache::get("user_{$user->id}_is_simple_user");
        if (null !== $isUserAnSimpleUser) {
            return $isUserAnSimpleUser;
        }

        $isUserAnSimpleUser = EmployeePositionUtility::isUserAnSimpleUser($user);
        $isUserAnSimpleUser && Cache::put(
            "user_{$user->id}_is_simple_user",
            true,
            now()->addHour()
        );

        return $isUserAnSimpleUser;
    }
}
