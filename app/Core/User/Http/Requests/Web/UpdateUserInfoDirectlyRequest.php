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

namespace App\Core\User\Http\Requests\Web;

use App\Core\Location\Entities\City;
use App\Core\Persona\Entities\Persona;
use App\Core\User\Entities\Job;
use App\Core\User\Entities\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateUserInfoDirectlyRequest extends FormRequest
{
    public function rules(): array
    {
        $currentUser = $this->route('user');

        return [
            'real_name' => ['nullable', 'string'],
            'display_name' => ['nullable', 'string'],
            'persona_id' => [
                'nullable',
                Rule::exists(Persona::class, 'id'),
            ],
            'city' => [
                'nullable',
                'string',
                Rule::exists(City::class, 'id'),
            ],
            'job_id' => [
                'nullable',
                function ($attribute, $value, $fail) {
                    if (!$value) {
                        return;
                    }

                    if (is_numeric($value)) {
                        $this->validateJobExists($attribute, $value, $fail);
                    } elseif (is_string($value)) {
                        $this->validateJobLength($attribute, $value, $fail);
                    }
                },
            ],
            'mobile' => [
                'required',
                'mobile',
                Rule::unique(User::class, 'mobile')->ignore($currentUser->id),
            ],
            'mobile_verified' => ['nullable'],
            'email' => [
                'nullable',
                'email',
                Rule::unique(User::class, 'email')->ignore($currentUser->id),
            ],
            'email_verified' => ['nullable'],
            'meta' => ['nullable', 'array'],
            'meta.instagram' => ['nullable', 'string'],
            'meta.telegram' => ['nullable', 'string'],
            'meta.whatsapp' => ['nullable', 'string'],
            'meta.linkedin' => ['nullable', 'string'],
        ];
    }

    public function attributes(): array
    {
        return [
            'display_name' => 'نام واقعی',
            'persona_id' => 'پرسونا',
            'job_id' => 'عنوان شغلی',
            'mobile_verified' => 'تایید شماره موبایل',
            'email_verified' => 'تایید ایمیل',
            'meta.instagram' => 'اینستاگرام',
            'meta.telegram' => 'تلگرام',
            'meta.whatsapp' => 'واتساپ',
            'meta.linkedin' => 'لینکدین',
        ];
    }

    private function validateJobExists($attribute, float|int|string $value, $fail): void
    {
        $exists = Rule::exists(Job::class, 'id');
        if (! validator([$attribute => $value], [$attribute => $exists])->passes()) {
            $fail(
                __(
                    'validation.exists',
                    [
                        'attribute' => __('validation.attributes.persona'),
                    ]
                )
            );
        }
    }

    private function validateJobLength($attribute, string $value, $fail): void
    {
        if (strlen($value) > 255) {
            $fail(
                __(
                    'validation.max.string',
                    [
                        'attribute' => __('validation.attributes.persona'),
                        'max' => 255,
                    ]
                )
            );
        }
    }
}
