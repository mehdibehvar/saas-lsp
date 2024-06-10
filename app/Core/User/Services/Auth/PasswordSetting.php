<?php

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
        $passPageConfigs = null;

        foreach ($loginFieldsList as $field) {
            $keys[]   = $field;
            $conf     = $this->fieldsConfig->getFieldConfig($field);
            $labels[] = $conf->label;

            $conf->require = true;
            $passPageConfigs             = $conf;
            $passPageConfigs->validation = $this->fieldsConfig->getPattern($field) ?? [];
        }

        asort($keys);
        $name = count($keys) > 1 ? implode('-', $keys) : $keys[0];
        if (count($keys) > 1) {
            $passPageConfigs->label       = 'شناسه ورود';
            $passPageConfigs->placeholder = 'شناسه ورود خود را وارد کنید';
            $passPageConfigs->tooltip     = sprintf('می‌تواند %s باشد', implode(' یا ', $labels));
        }

        $authField = new AuthField(
            $name,
            $passPageConfigs->validation,
            $passPageConfigs
        );

        return new AuthPriority('password', $authField);
    }
}
