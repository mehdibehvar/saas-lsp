<?php
namespace App\Core\User\Services\Auth\Validators;

use App\Core\User\Services\Auth\AuthSetting;
use App\Core\User\Services\Auth\Validators\PasswordDifficultyRule;
use App\Core\User\Services\Auth\Validators\UniqueKeyRule;
use App\Core\User\Services\Auth\Validators\UniqueKeyUniqueRule;
use App\Http\Requests\BaseRequest;

class OnboardingRequest extends BaseRequest
{
    public function rules(): array
    {
        $otherRules = [
            'name'          => [
                'nullable', 'string', 'min:3',
            ],
            'real_name'     => [
                'nullable', 'string', 'min:3',
            ],
            'display_name'  => [
                'nullable', 'string', 'min:3',
            ],
            'national_code' => [
                'nullable',
                'string',
                'min:3',
                new UniqueKeyRule(),
                new UniqueKeyUniqueRule(),
            ],
            'username'      => [
                'nullable',
                'string',
                'min:3',
                new UniqueKeyRule(),
                new UniqueKeyUniqueRule(),
            ],
            'email'         => [
                'nullable', 'email',
                new UniqueKeyRule(),
                new UniqueKeyUniqueRule(),
            ],
            'mobile'        => [
                'nullable',
                'numeric',
                'mobile',
                new UniqueKeyRule(),
                new UniqueKeyUniqueRule(),
            ],
            'password'      => [
                'nullable',
                new PasswordDifficultyRule(),
            ],
            'gender'        => [
                'nullable', 'in:m,f',
            ],
        ];

        $setting         = (AuthSetting::getInstance())->settings;
        $recaptchaStatus = setting('google_recaptcha_v3_status');

        $rules = [];
        foreach ($setting->registrationFields as $field) {
            $rules[$field->name] = array_merge(
                $field->configs->require && $field->name != 'password' ? ['required'] : [],
                
                $otherRules[$field->name] ?? [],
                !empty($field->validation) ? ["regex:/" . $field->validation['pattern'] . "/"] : [],
            );
        }

        if ($recaptchaStatus) {
            $rules['g-recaptcha-response'] = [
                'required',
                'captcha',
            ];
        }

        return $rules;
    }
}
