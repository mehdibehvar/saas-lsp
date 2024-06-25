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

namespace App\Core\User\Services\Auth\Validators;

use App\Core\User\Services\Auth\AuthSetting;
use App\Http\Requests\BaseRequest;

class OnboardingRequest extends BaseRequest
{
    protected const NAME_RULES = ['nullable', 'string', 'min:3', 'max:100'];

    protected const NATIONAL_CODE_RULES = ['nullable', 'string', 'min:10'];

    protected const USERNAME_RULES = ['nullable', 'string', 'min:3', 'max:100'];

    protected const EMAIL_RULES = ['nullable', 'email'];

    protected const MOBILE_RULES = ['nullable', 'numeric', 'mobile'];

    protected const PASSWORD_RULES = ['nullable', 'min:5'];

    protected const GENDER_RULES = ['nullable', 'in:m,f'];

    public function rules(): array
    {
        $otherRules = $this->getOtherRules();

        $setting         = AuthSetting::getInstance()->settings;
        $recaptchaStatus = setting('google_recaptcha_v3_status');

        $rules = [];
        foreach ($setting->registrationFields as $field) {
            $rules[$field->name] = $this->mergeRules($field, $otherRules);
        }

        if ($recaptchaStatus) {
            $rules['g-recaptcha-response'] = ['required', 'captcha'];
        }

        return $rules;
    }

    protected function getOtherRules(): array
    {
        return [
            'name'          => self::NAME_RULES,
            'real_name'     => self::NAME_RULES,
            'display_name'  => self::NAME_RULES,
            'national_code' => array_merge(
                self::NATIONAL_CODE_RULES,
                [
                    new UniqueKeyUniqueRule()
                ]
            ),
            'username' => array_merge(
                self::USERNAME_RULES,
                [
                    new UniqueKeyUniqueRule()
                ]
            ),
            'email' => array_merge(
                self::EMAIL_RULES,
                [
                    new UniqueKeyUniqueRule()
                ]
            ),
            'mobile' => array_merge(
                self::MOBILE_RULES,
                [
                    new UniqueKeyUniqueRule()
                ]
            ),
            'password' => array_merge(
                self::PASSWORD_RULES,
                [
                    new PasswordDifficultyRule()
                ]
            ),
            'gender' => self::GENDER_RULES,
            'city' => [
                'nullable',
                'int',
                'exists:location_cities,id'
            ],
            'birth_date' => [
                'nullable', 'date'
            ]
        ];
    }

    private function mergeRules($field, $otherRules): array
    {
        return array_merge(
            $field->configs->require && 'password' !== $field->name ? ['required'] : [],
            $otherRules[$field->name] ?? [],
            !empty($field->validation) ? ['regex:/' . $field->validation['pattern'] . '/'] : []
        );
    }
}
