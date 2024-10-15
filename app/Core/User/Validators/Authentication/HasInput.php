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

namespace App\Core\User\Validators\Authentication;

use App\Core\User\Entities\User;

trait HasInput
{
    public function hasCustomError(): bool
    {
        $input = (string) $this->get('input');
        $userLoginFields = get_user_login_fields();

        if ($this->isSingleFieldInvalid(
            'email',
            $userLoginFields,
            $input,
            'شما تنها به وسیله ایمیل می‌توانید وارد شوید!'
        )) {
            return true;
        }

        if ($this->isSingleFieldInvalid(
            'mobile',
            $userLoginFields,
            $input,
            'شما تنها به وسیله موبایل می‌توانید وارد شوید!'
        )) {
            return true;
        }

        if ($this->isValidUserField('national_code', $input)) {
            return false;
        }

        if ($this->isValidUserField('email', $input)) {
            return false;
        }

        if ($this->isValidUserField('mobile', $input)) {
            return false;
        }

        if ($this->isUsernameOrNationalCodeValid($userLoginFields, $input)) {
            return false;
        }

        if ($this->isFieldNotAllowed(
            'email',
            $userLoginFields,
            $input,
            'ورود با ایمیل امکان پذیر نیست!'
        )) {
            return true;
        }

        if ($this->isFieldNotAllowed(
            'mobile',
            $userLoginFields,
            $input,
            'ورود با موبایل امکان پذیر نیست!'
        )) {
            return true;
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

    private function isSingleFieldInvalid(
        string $field,
        array $userLoginFields,
        string $input,
        string $errorMessage
    ): bool {
        if (1 === \count($userLoginFields)
            && \in_array($field, $userLoginFields, true)
            && ! $this->isValidField($field, $input)
        ) {
            $this->setError($errorMessage);

            return true;
        }

        return false;
    }

    private function isValidField(string $field, string $input): bool
    {
        $validationFunction = 'is_valid_'.$field;

        return $validationFunction($input);
    }

    private function isValidUserField(string $field, string $input): bool
    {
        return \in_array($field, get_user_login_fields(), true)
            && $this->isValidField($field, $input)
            && User::query()->where($field, '=', $input)->exists();
    }

    private function isUsernameOrNationalCodeValid(array $userLoginFields, string $input): bool
    {
        return (\in_array('username', $userLoginFields, true) || \in_array('national_code', $userLoginFields, true))
            && User::query()->where('username', '=', $input)
                ->orWhere('national_code', '=', $input)
                ->exists();
    }

    private function isFieldNotAllowed(string $field, array $userLoginFields, string $input, string $errorMessage): bool
    {
        if (! \in_array($field, $userLoginFields, true) && $this->isValidField($field, $input)) {
            $this->setError($errorMessage);

            return true;
        }

        return false;
    }
}
