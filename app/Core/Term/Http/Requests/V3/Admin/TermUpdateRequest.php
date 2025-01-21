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

namespace App\Core\Term\Http\Requests\V3\Admin;

use App\Core\Term\Enums\TermModule;
use App\Core\Term\Enums\TermType;
use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

/**
 * Term Update Request Validation.
 *
 * Handles validation rules for updating existing terms with unique constraint checks
 * considering soft deletes and excluding the current record.
 *
 * @author Behnam Moradi
 */
class TermUpdateRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed> Array of validation rules
     *
     * @author Behnam Moradi
     */
    public function rules(): array
    {
        return [
            'type' => [
                'required',
                Rule::in(array_column(TermType::cases(), 'value')),
            ],
            'name_en' => 'string|min:2',
            'name_fa' => 'string|min:2',
            'module'  => [
                'required',
                Rule::in(array_column(TermModule::cases(), 'value')),
            ],
            'related_keywords' => 'nullable',
            'content'          => 'nullable',
            'is_featured'      => 'boolean',
            'unique_id'        => 'nullable|string|size:32',
            'parent_id'        => [
                'nullable',
                Rule::exists('core_terms', 'id')->where(function ($query) {
                    return $query->where('type', $this->input('type'))
                        ->where('id', '!=', $this->route('id')) // Prevent self-reference
                    ;
                }),
            ],
            'slug' => [
                'required',
                Rule::unique('core_terms', 'slug')->where(function ($query) {
                    return $query->where('type', $this->input('type'))
                        ->where('module', $this->input('module'))
                        ->where('id', '!=', $this->route('id')) // Ignore current record
                    ;
                }),
            ],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string> Array of custom error messages
     *
     * @author Behnam Moradi
     */
    public function messages(): array
    {
        return [
            'type.required' => 'نوع ترم الزامی است',
            'type.in'       => 'نوع ترم انتخاب شده معتبر نیست',

            'name_en.required' => 'نام انگلیسی الزامی است',
            'name_en.min'      => 'نام انگلیسی باید حداقل ۲ کاراکتر باشد',

            'name_fa.required' => 'نام فارسی الزامی است',
            'name_fa.min'      => 'نام فارسی باید حداقل ۲ کاراکتر باشد',

            'module.required' => 'ماژول الزامی است',
            'module.in'       => 'ماژول انتخاب شده معتبر نیست',

            'unique_id.string' => 'شناسه یکتا باید رشته باشد',
            'unique_id.size'   => 'شناسه یکتا باید دقیقاً ۳۲ کاراکتر باشد',

            'parent_id.exists' => 'ترم والد انتخاب شده معتبر نیست',

            'slug.required' => 'نامک الزامی است',
            'slug.unique'   => 'این نامک قبلاً برای ترم دیگری در همین نوع و ماژول استفاده شده است',

            'is_featured.boolean' => 'مقدار ویژه بودن باید درست یا نادرست باشد',
        ];
    }

    /**
     * Prepare the data for validation.
     *
     * @author Behnam Moradi
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_featured' => filter_var($this->input('is_featured', false), FILTER_VALIDATE_BOOLEAN),
        ]);
    }
}
