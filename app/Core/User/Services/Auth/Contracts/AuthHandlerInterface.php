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

use App\Core\Notify\Entities\Notification;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\User\Entities\User;
use App\Core\User\Services\Auth\Types\Authed;

interface AuthHandlerInterface
{
    public function auth(string $pass): Authed;

    public function login(string $pass): Authed;

    public function logout(?string $token = null): bool;

    public function register(User $newUser, string $pass): Authed;

    public function changePassword(User $user, string $pass, string $newPass): Authed;

    public function resetPassword(User $user, string $code, string $pass, string $repeatPass): Authed;

    public function sendCode(NotificationChannel $notifType, User|null $user = null);
}
