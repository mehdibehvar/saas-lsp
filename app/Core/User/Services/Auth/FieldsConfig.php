<?php
namespace App\Core\User\Services\Auth;

use App\Core\User\Services\Auth\Types\AuthField;
use App\Core\User\Services\Auth\Types\AuthFieldConfig;
use App\Core\User\Services\Auth\Types\FieldConfigsCollection;
use App\Core\User\Services\Auth\Types\AuthFieldPattern;

class FieldsConfig
{
    private array $patterns;
    private FieldConfigsCollection $fieldsConfig;

    public function __construct()
    {
        $this->patterns = [
            'email'    => new AuthFieldPattern('[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,4}$', 'Valid email!'),
            'username' => new AuthFieldPattern('[0a-z9._]{5,20}', 'Only lowercase character and digit, min len 5 and max is 20'),
            'mobile'   => new AuthFieldPattern('[0-9]{9}', 'Start with 09 and 11 len'),
            'phone'    => new AuthFieldPattern('[0-9]{9}', 'Start with 09 and 11 len'),
            'password' => new AuthFieldPattern('^(?=.*[0-9])(?=.*[a-z])(?=.*[A-Z])(?=.*\W)(?!.* ).{8,16}$', 'Password must contain one digit from 1 to 9, one lowercase letter, one uppercase letter, one special character, no space, and it must be 8-16 characters long.'),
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

        if (is_array($fields) && !empty($fields)) {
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
