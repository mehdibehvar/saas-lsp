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

namespace App\Core\Term\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Core\Term\Enums\TermModule;
use App\Core\Term\Enums\TermType;
use Illuminate\Validation\Rule;

class CreateTermValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'type'             => 'required',
            'slug'             => ['required', Rule::unique('core_terms', 'slug')->where('type', $this->requestData['type'])->where('module', $this->requestData['module'])],
            'name_en'          => 'required|min:2',
            'name_fa'          => 'required|min:2',
            'related_keywords' => 'nullable',
            'content'          => 'nullable',
            'is_featured'      => 'boolean',
            'unique_id'        => 'string|size:32',
            'parent_id'        => ['nullable', Rule::exists('core_terms', 'id')->where('type', $this->requestData['type'])],
            'module'           => 'required',
        ];
    }

    public function hasCustomError(): bool
    {
        if (!TermType::tryFrom($this->requestData['type']) instanceof TermType) {
            $this->setError('تایپ معتبر نیست!');

            return true;
        }

        if (!TermModule::tryFrom($this->requestData['module']) instanceof TermModule) {
            $this->setError('ماژول انتخابی معتبر نیست!');

            return true;
        }

        return false;
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->requestData['is_featured'] = filter_var($this->requestData['is_featured'] ?? false, FILTER_VALIDATE_BOOLEAN);
    }
}
