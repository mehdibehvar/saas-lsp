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

use App\Core\Term\Entities\Term;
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
        $term  = $this->getTerm();
        $table = (new Term())->getTable();

        return [
            'type' => [
                'sometimes',
                Rule::in(array_column(TermType::cases(), 'value')),
            ],
            'name_en' => 'sometimes|string|min:3',
            'name_fa' => 'sometimes|string|min:3',
            'module'  => [
                'sometimes',
                Rule::in(array_column(TermModule::cases(), 'value')),
            ],
            'content'     => 'nullable',
            'is_featured' => 'sometimes|boolean',
            'parent_id'   => [
                'nullable',
                Rule::exists($table, 'id')->where(function ($query) use ($term) {
                    return $query->where('type', $this->input('type', $term->type))
                        ->where('id', '!=', $this->route('id')) // Prevent self-reference
                        ->whereNull('deleted_at')
                    ;
                }),
            ],
            'slug' => [
                'sometimes',
                Rule::unique($table, 'slug')->where(function ($query) use ($term) {
                    $query->where('type', $this->input('type', $term->type))
                        ->where('id', '!=', $this->route('id'))
                        ->whereNull('deleted_at')
                    ;

                    if ($this->input('type', $term->type) !== TermType::Tag->value) {
                        $query->where('module', $this->input('module', $term->module));
                    }

                    return $query;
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
            'type.in'             => 'نوع ترم انتخاب شده معتبر نیست',
            'name_en.string'      => 'نام انگلیسی باید یک متن باشد',
            'name_en.min'         => 'نام انگلیسی باید حداقل ۳ کاراکتر باشد',
            'name_fa.string'      => 'عنوان فارسی باید یک متن باشد',
            'name_fa.min'         => 'نام فارسی باید حداقل ۳ کاراکتر باشد',
            'module.in'           => 'ماژول انتخاب شده معتبر نیست',
            'parent_id.exists'    => 'ترم والد انتخاب شده معتبر نیست',
            'slug.unique'         => 'این نامک قبلاً برای ترم دیگری در همین نوع و ماژول استفاده شده است',
            'is_featured.boolean' => 'مقدار ویژه بودن باید درست یا نادرست باشد',
        ];
    }

    /**
     * Get the term being updated.
     */
    protected function getTerm(): Term
    {
        return Term::findOrFail($this->route('id'));
    }

    /**
     * Prepare the data for validation.
     *
     * @author Behnam Moradi
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('is_featured')) {
            $this->merge([
                'is_featured' => filter_var($this->input('is_featured'), FILTER_VALIDATE_BOOLEAN),
            ]);
        }
    }
}
