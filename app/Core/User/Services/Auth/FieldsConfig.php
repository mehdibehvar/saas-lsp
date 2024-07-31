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

namespace App\Core\User\Services\Auth;

use App\Core\User\Services\Auth\Types\AuthFieldConfig;
use App\Core\User\Services\Auth\Types\AuthFieldPattern;
use App\Core\User\Services\Auth\Types\FieldConfigsCollection;

class FieldsConfig
{
    private array $patterns;

    private FieldConfigsCollection $fieldsConfig;

    public function __construct()
    {
        $this->patterns = [
            'email'    => new AuthFieldPattern('[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,9}$', __('user::user.validation.email')),
            'username' => new AuthFieldPattern('[0a-z9._]{5,20}', __('user::user.validation.username')),
            'mobile'   => new AuthFieldPattern('[0-9]{9}', __('user::user.validation.mobile')),
            'phone'    => new AuthFieldPattern('[0-9]{9}', __('user::user.validation.phone')),
            'password' => new AuthFieldPattern('^(?=.*[0-9])(?=.*[a-z])(?=.*[A-Z])(?=.*\W)(?!.* ).{8,16}$', __('user::user.validation.password')),
        ];

        $this->fieldsConfig = new FieldConfigsCollection([
            'email'        => new AuthFieldConfig('ایمیل: youremail@xyz.com', 'ایمیل', 7, 100),
            'mobile'       => new AuthFieldConfig('موبایل: ۰۹۱۱۱۱۱۱۱۱۱', 'شماره موبایل', 11, 11),
            'password'     => new AuthFieldConfig('گذرواژه شما حدقل ۸ و حداکثر ۱۶', 'رمز عبور', 8, 16),
            'username'     => new AuthFieldConfig('نام کاربری خود را وارد کنید.', 'نام کاربری', 3, 60),
            'nationalcode' => new AuthFieldConfig('کد ملی خود را وارد کنید.', 'کد ملی', 10, 10),
            'display_name' => new AuthFieldConfig('نام خود را وارد کنید.', 'نام', 3, 60),
        ]);
    }

    public function getPattern(string $field): ?AuthFieldPattern
    {
        return $this->patterns[$field] ?? null;
    }

    public function getFieldConfig(string $field): ?AuthFieldConfig
    {
        $conf = $this->fieldsConfig->get($field);
        if (null === $conf) {
            $defaultConf = new AuthFieldConfig(
                config('platform.available_registration_fields.' . $field, $field) . ' را وارد کنید...',
                config('platform.available_registration_fields.' . $field, $field)
            );

            $this->fieldsConfig->put(
                $field,
                $defaultConf
            );

            return $defaultConf;
        }

        return $conf;
    }

    public function getRequiredFields(): array
    {
        $fields = json_decode(setting('required_registration_fields'), true);

        if (\is_array($fields) && !empty($fields)) {
            return $fields;
        }

        return config('platform.default_required_registration_fields');
    }

    public function getDefaultRegistrationFields(): FieldConfigsCollection
    {
        return new FieldConfigsCollection([
            'email'        => new AuthFieldConfig('ایمیل: youremail@xyz.com', 'ایمیل', 7, 100),
            'mobile'       => new AuthFieldConfig('موبایل: ۰۹۱۱۱۱۱۱۱۱۱', 'شماره موبایل', 11, 11),
            'password'     => new AuthFieldConfig('گذرواژه شما حدقل ۸ و حداکثر ۱۶', 'رمز عبور', 8, 16),
            'username'     => new AuthFieldConfig('نام کاربری خود را وارد کنید.', 'نام کاربری', 3, 60),
            'nationalcode' => new AuthFieldConfig('کد ملی خود را وارد کنید.', 'کد ملی', 10, 10),
            'display_name' => new AuthFieldConfig('نام خود را وارد کنید.', 'نام', 3, 60),
        ]);
    }
}
