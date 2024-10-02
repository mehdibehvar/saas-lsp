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

namespace App\Core\User\Services\OTPService;

use App\Core\User\Services\Auth\FieldsConfig;
use App\Core\User\Services\Auth\Types\AuthField;
use App\Core\User\Services\Auth\Types\AuthFieldCollection;
use App\Core\User\Services\Auth\Types\AuthFieldConfig;
use App\Core\User\Services\Auth\Types\AuthPriority;
use App\Core\User\Services\Auth\Types\OTPSetting as TypesOTPSetting;

class OTPSetting
{
    private bool $enabled;

    private int $codeLength;

    private FieldsConfig $fieldsConfig;

    public function __construct(FieldsConfig $fieldsConfig)
    {
        $this->fieldsConfig = $fieldsConfig;
        $this->enabled      = '' !== (string) setting('_env_sms_api_key') || '' !== (string) setting('_env_mail_host');
        $this->codeLength   = (int) setting('_env_sms_verification_code_length', 6);
    }

    public function isEnabled(): bool
    {
        return $this->enabled;
    }

    public function getOtpConfig(AuthFieldCollection $loginFieldsList): AuthPriority
    {
        $email  = $loginFieldsList->contains('email');
        $mobile = $loginFieldsList->contains('mobile');

        $name       = $this->getFieldName($email, $mobile);
        $validation = $this->getValidationPattern($email, $mobile);
        $config     = $this->getFieldConfig($email, $mobile);

        $usernameExists     = $loginFieldsList->contains('username');
        $nationalCodeExists = $loginFieldsList->contains('national_code');
        $help               = $this->getHelpText($usernameExists, $nationalCodeExists);

        $conf          = new AuthFieldConfig($config['placeholder'], $config['label']);
        $conf->require = true;

        $priority = new AuthPriority(
            'otp',
            new AuthField(
                $name,
                $validation,
                $conf
            )
        );

        $priority->help = $help;

        return $priority;
    }

    public function getOtpSettings(): TypesOTPSetting
    {
        return new TypesOTPSetting($this->enabled, $this->codeLength);
    }

    private function getValidationPattern(bool $email, bool $mobile): array
    {
        return ($email && $mobile) ?
        [
            'pattern' => '',
            'message' => 'ایمیل یا شماره موبایل صحیح نیست! موبایل باید با ۰۹ شروع شود و ایمیل حتما @ داشته باشد.',
        ] :
        $this->fieldsConfig->getPattern($email ? 'email' : 'mobile')->toArray();
    }

    private function getFieldConfig(bool $email, bool $mobile): array
    {
        return ($email && $mobile) ?
        [
            'placeholder' => 'ایمیل یا موبایل خود را برای دریافت کد یکبار مصرف وارد کنید.',
            'label'       => 'ایمیل یا موبایل',
        ] :
        [
            'placeholder' => $this->fieldsConfig->getFieldConfig($email ? 'email' : 'mobile')->placeholder,
            'label'       => $this->fieldsConfig->getFieldConfig($email ? 'email' : 'mobile')->label,
        ];
    }

    private function getHelpText(bool $usernameExists, bool $nationalCodeExists): string
    {
        if ($usernameExists || $nationalCodeExists) {
            return sprintf(
                'برای ورود با %s باید از رمز عبور ثابت استفاده کنید.',
                $this->getFieldNamesForHelpText($usernameExists, $nationalCodeExists)
            );
        }

        return '';
    }

    private function getFieldNamesForHelpText(bool $usernameExists, bool $nationalCodeExists): string
    {
        $fields = [];
        if ($usernameExists) {
            $fields[] = 'نام کاربری';
        }
        if ($nationalCodeExists) {
            $fields[] = 'کدملی';
        }

        return implode(' یا ', $fields);
    }

    private function getFieldName(bool $email, bool $mobile): string
    {
        return ($email && $mobile) ? 'email-mobile' : ($email ? 'email' : 'mobile');
    }
}
