<?php

declare (strict_types = 1);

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

use App\Core\User\Services\Auth\Types\AuthField;
use App\Core\User\Services\Auth\Types\AuthFieldCollection;
use App\Core\User\Services\Auth\Types\AuthPriority;

class PasswordSetting
{
    private FieldsConfig $fieldsConfig;

    public function __construct(FieldsConfig $fieldsConfig)
    {
        $this->fieldsConfig = $fieldsConfig;
    }

    public function getAuthWithPassConfig(AuthFieldCollection $loginFieldsList): AuthPriority
    {
        $keys            = [];
        $labels          = [];
        $validation      = [];
        $passPageConfigs = null;

        foreach ($loginFieldsList as $field) {
            $keys[]          = $field;
            $passPageConfigs = $this->fieldsConfig->getFieldConfig($field);
            $labels[]        = $passPageConfigs->label;
            $passPageConfigs->require = true;
            $validation               = $this->fieldsConfig->getPattern($field)?->toArray() ?? [];
        }

        asort($keys);
        $name = \count($keys) > 1 ? implode('-', $keys) : $keys[0];
        if (\count($keys) > 1) {
            $passPageConfigs->label       = 'شناسه ورود';
            $passPageConfigs->placeholder = 'شناسه ورود خود را وارد کنید';
            $passPageConfigs->tooltip     = sprintf('می‌تواند %s باشد', implode(' یا ', $labels));
        }

        $authField = new AuthField(
            $name,
            $validation,
            $passPageConfigs
        );

        return new AuthPriority('password', $authField);
    }
}
