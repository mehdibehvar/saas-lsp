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

namespace App\Core\Authentication\Validators;

use App\Core\User\Entities\User;

trait HasInput
{
    public function hasCustomError(): bool
    {
        $input           = (string) $this->get('input');
        $userLoginFields = get_user_login_fields();

        if (1 === \count($userLoginFields) && \in_array('email', $userLoginFields, true) && !is_valid_email($input)) {
            $this->setError('شما تنها به وسیله ایمیل می‌توانید وارد شوید!');

            return true;
        }

        if (1 === \count($userLoginFields) && \in_array('mobile', $userLoginFields, true) && !is_valid_mobile($input)) {
            $this->setError('شما تنها به وسیله موبایل می‌توانید وارد شوید!');

            return true;
        }

        if (\in_array('national_code', $userLoginFields, true) && is_valid_national_code($input)) {
            if (User::query()->where('national_code', '=', $input)->exists()) {
                return false;
            }
        }

        if (\in_array('email', $userLoginFields, true) && is_valid_email($input)) {
            if (User::query()->where('email', '=', $input)->exists()) {
                return false;
            }
        }

        if (\in_array('mobile', $userLoginFields, true) && is_valid_mobile($input)) {
            if (User::query()->where('mobile', '=', $input)->exists()) {
                return false;
            }
        }

        if (\in_array('username', $userLoginFields, true) || \in_array('national_code', $userLoginFields, true)) {
            if (User::query()->where('username', '=', $input)
                ->orWhere('national_code', '=', $input)->exists()) {
                return false;
            }
        }
        $this->setStatusCode(423);
        $this->setError('شما در سایت عضو نیستید ابتدا در سایت عضو شوید.');

        return true;
    }

    public function attributes(): array
    {
        return [
            'input' => auth_label(),
        ];
    }
}
