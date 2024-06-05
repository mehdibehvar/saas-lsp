<?php

namespace App\Core\User\Services\Auth;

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
        $this->enabled      = strlen((string) setting('_env_sms_api_key')) > 0 || strlen((string) setting('_env_mail_host')) > 0;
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

        $name       = ($email && $mobile) ? 'email-mobile' : ($email ? 'email' : 'mobile');
        $validation = $this->getValidationPattern($email, $mobile);

        $config = $this->getFieldConfig($email, $mobile);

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

    private function getValidationPattern(bool $email, bool $mobile): array
    {
        return ($email && $mobile) ?
        [
            'pattern' => '^(?:\[0-9]{9}|\w+@\w+\.\w{2,3})$',
            'message' => 'ایمیل یا شماره موبایل صحیح نیست! موبایل باید با ۰۹ شروع شود و ایمیل حتما @ داشته باشد.',
        ] :
        $this->fieldsConfig->getFieldConfig($email ? 'email' : 'mobile')->validation;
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
                ($usernameExists ? 'نام کاربری' : '') .
                ($usernameExists && $nationalCodeExists ? ' یا ' : '') .
                ($nationalCodeExists ? 'کدملی' : '')
            );
        }

        return '';
    }

    public function getOtpSettings(): TypesOTPSetting
    {
        return new TypesOTPSetting($this->enabled, $this->codeLength);
    }
}
