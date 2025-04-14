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
 * Term Store Request Validation.
 *
 * Handles validation rules for creating new terms with unique constraint checks
 * considering soft deletes.
 *
 * @author Behnam Moradi
 */
class TermStoreRequest extends BaseRequest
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
            'name_en' => 'required|string|min:2',
            'name_fa' => 'required|string|min:2',
            'module'  => [
                'required',
                Rule::in(array_column(TermModule::cases(), 'value')),
            ],
            'content'     => 'nullable',
            'is_featured' => 'boolean',
            'unique_id'   => 'nullable|string|size:32',
            'parent_id'   => [
                'nullable',
                Rule::exists('core_terms', 'id')->where(function ($query) {
                    return $query->where('type', $this->type);
                }),
            ],
            'slug' => [
                'required',
                Rule::unique('core_terms', 'slug')
                    ->where(function ($query) {
                        $query->where('type', $this->type)
                            ->whereNull('deleted_at')
                        ;

                        if ($this->type !== TermType::Tag->value) {
                            $query->where('module', $this->module);
                        }

                        return $query;
                    }),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'slug.unique'      => 'نامک باید منحصر به فرد باشد',
            'type.required'    => 'نوع ترم الزامی است',
            'type.in'          => 'نوع ترم انتخاب شده معتبر نیست',
            'name_en.required' => 'نام انگلیسی الزامی است',
            'name_en.string'   => 'نام انگلیسی باید یک متن باشد',
            'name_en.min'      => 'نام انگلیسی باید حداقل ۲ کاراکتر باشد',
            'name_fa.required' => 'نام فارسی الزامی است',
            'name_fa.string'   => 'نام فارسی باید یک متن باشد',
            'name_fa.min'      => 'نام فارسی باید حداقل ۲ کاراکتر باشد',
            'module.required'  => 'ماژول الزامی است',
            'module.in'        => 'ماژول انتخاب شده معتبر نیست',
            'slug.required'    => 'نامک الزامی است',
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
            'is_featured' => filter_var($this->is_featured ?? false, FILTER_VALIDATE_BOOLEAN),
        ]);
    }
}
