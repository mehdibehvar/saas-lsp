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

use App\Core\User\Services\Auth\Types\AuthField;
use App\Core\User\Services\Auth\Types\AuthFieldCollection;
use App\Core\User\Services\Auth\Types\AuthPriorityCollection;
use App\Core\User\Services\Auth\Types\AuthSettingDTO;
use Carbon\Carbon;

class AuthSetting
{
    public AuthSettingDTO $settings;

    private AuthFieldCollection $loginFieldsList;

    private static ?AuthSetting $instance = null;

    private function __construct(
        private OTPSetting $otpSetting,
        private PasswordSetting $passwordSetting,
        private FieldsConfig $fieldsConfig
    ) {
        $this->otpSetting   = $otpSetting;
        $this->fieldsConfig = $fieldsConfig;

        $loginFields    = $this->userLoginFields();
        $this->settings = new AuthSettingDTO(
            $loginFields,
            $this->registrationFields(),
            $this->verificationFields(),
            $this->authTitle($loginFields),
            $this->otpSetting->getOtpSettings($loginFields),
            $this->setExpiration()
        );
    }

    public static function getInstance(
        ?OTPSetting $otpSetting = null,
        ?PasswordSetting $passwordSetting = null,
        ?FieldsConfig $fieldsConfig = null
    ): self {
        if (null === self::$instance) {
            $otpSetting      = null      === $otpSetting ? app(OTPSetting::class) : $otpSetting;
            $passwordSetting = null === $passwordSetting ? app(PasswordSetting::class) : $passwordSetting;
            $fieldsConfig    = null    === $fieldsConfig ? app(FieldsConfig::class) : $fieldsConfig;

            self::$instance = new self($otpSetting, $passwordSetting, $fieldsConfig);
        }

        return self::$instance;
    }

    private function userLoginFields(): AuthPriorityCollection
    {
        if (isset($this->settings) && !$this->settings->loginFields->isEmpty()) {
            return $this->settings->loginFields;
        }

        $fields = json_decode(setting('user_login_fields'), true);

        $this->loginFieldsList = new AuthFieldCollection(
            !\is_array($fields) || empty($fields)
            ? config('platform.default_user_login_fields') : $fields
        );

        return $this->createLoginPriorities();
    }

    private function createLoginPriorities(): AuthPriorityCollection
    {
        $loginPriorities = new AuthPriorityCollection();

        if ($this->shouldUseOtpFirst()) {
            $this->addOtpAndPasswordPriorities($loginPriorities);

            return $loginPriorities;
        }

        $this->addPasswordAndOtpPriorities($loginPriorities);

        return $loginPriorities;
    }

    private function shouldUseOtpFirst(): bool
    {
        return 'otp' === $this->getAuthFirstPriority() && $this->otpSetting->isEnabled();
    }

    private function addOtpAndPasswordPriorities(AuthPriorityCollection $loginPriorities): void
    {
        $loginPriorities->put('priority1', $this->otpSetting->getOtpConfig($this->loginFieldsList));
        $loginPriorities->put('priority2', $this->passwordSetting->getAuthWithPassConfig($this->loginFieldsList));
    }

    private function addPasswordAndOtpPriorities(AuthPriorityCollection $loginPriorities): void
    {
        $loginPriorities->put('priority1', $this->passwordSetting->getAuthWithPassConfig($this->loginFieldsList));
        if ($this->otpSetting->isEnabled()) {
            $loginPriorities->put('priority2', $this->otpSetting->getOtpConfig($this->loginFieldsList));
        }
    }

    private function registrationFields(): AuthFieldCollection
    {
        $fields = json_decode(setting('registration_fields'), true);
        if (!\is_array($fields) || empty($fields)) {
            return $this->fieldsConfig->getDefaultRegistrationFields();
        }

        $required           = $this->fieldsConfig->getRequiredFields();
        $registrationFields = new AuthFieldCollection();
        foreach ($fields as $field) {
            $conf          = $this->fieldsConfig->getFieldConfig($field);
            $conf->require = \in_array($field, $required, true);
            $registrationFields->put(
                $field,
                new AuthField(
                    $field,
                    [],
                    $conf
                )
            );
        }

        return $registrationFields;
    }

    private function verificationFields(): array
    {
        $verificationFields = json_decode(setting('verification_fields'), true);

        return $verificationFields ?? [];
    }

    private function authTitle(AuthPriorityCollection $loginFields): string
    {
        if ('otp' === $loginFields->get('priority1')->authType) {
            return $loginFields->get('priority1')->field->configs->label;
        }

        $usernameLabel        = setting('username_label');
        $availableLoginFields = config('platform.available_user_login_fields');

        $labels = array_map(
            static function ($field) use ($usernameLabel, $availableLoginFields) {
                if ('username' === $field && $usernameLabel) {
                    return $usernameLabel;
                }

                return $availableLoginFields[$field] ?? $field;
            },
            $this->loginFieldsList->toArray()
        );

        return implode(' یا ', $labels);
    }

    private function setExpiration(): Carbon
    {
        return Carbon::now()->addDays(100);
    }

    private function getAuthFirstPriority(): string
    {
        return setting('auth_type_priority', 'password');
    }
}
