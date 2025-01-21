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
            'name_en' => 'required|min:2',
            'name_fa' => 'required|min:2',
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
                    return $query->where('type', $this->type);
                }),
            ],
            'slug' => [
                'required',
                Rule::unique('core_terms', 'slug')
                    ->where(function ($query) {
                        return $query->where('type', $this->type)
                            ->where('module', $this->module)
                            ->whereNull('deleted_at')
                        ;
                    }),
            ],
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
