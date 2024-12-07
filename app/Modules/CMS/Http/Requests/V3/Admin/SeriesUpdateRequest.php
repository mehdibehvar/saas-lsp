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

namespace App\Modules\CMS\Http\Requests\V3\Admin;

use App\Http\Requests\BaseRequest;
use App\Modules\CMS\Enums\SeriesStatus;
use App\Modules\CMS\Enums\SeriesType;
use Illuminate\Validation\Rule;

/**
 * Request validator for updating existing series in the CMS.
 *
 * This class handles validation for series update requests. It differs from
 * SeriesStoreRequest in that all fields are optional ('sometimes' rule),
 * allowing partial updates. The slug uniqueness check excludes the current
 * series being updated.
 */
class SeriesUpdateRequest extends BaseRequest
{
    /**
     * Get the validation rules for updating a series.
     *
     * Defines the validation rules for:
     * - Unique slug (excluding current series)
     * - Multilingual titles (Persian and English)
     * - Series type from predefined enum values
     * - Optional description with minimum length
     * - Series status from predefined enum values
     * - Media unique identifier format
     * - Optional cache data
     *
     * All fields use the 'sometimes' rule to allow partial updates.
     *
     * @return array<string, array<int, Rule|string>> Array of validation rules
     */
    public function rules(): array
    {
        return [
            'slug'        => ['sometimes', 'string', 'min:3', 'max:150', Rule::unique('cms_series', 'slug')->ignore($this->route('id'))],
            'title_fa'    => ['sometimes', 'string', 'min:3', 'max:255'],
            'title_en'    => ['sometimes', 'string', 'min:3', 'max:255'],
            'type'        => ['sometimes', 'string', 'in:' . implode(',', array_column(SeriesType::cases(), 'value'))],
            'description' => ['nullable', 'string', 'min:10'],
            'status'      => ['sometimes', 'string', 'in:' . implode(',', array_column(SeriesStatus::cases(), 'value'))],
            'unique_id'   => ['string', 'size:32'],
            'cache'       => ['nullable', 'array'],
        ];
    }

    /**
     * Get custom validation error messages.
     *
     * Provides Persian (Farsi) language error messages for validation failures.
     * Messages cover all possible validation scenarios including:
     * - Field format errors
     * - Length constraints (min/max)
     * - Unique constraints for slug
     * - Enumeration value constraints for type and status
     *
     * While fields are optional for updates, these messages are maintained
     * for cases where the fields are provided but invalid.
     *
     * @return array<string, string> Array of custom error messages
     */
    public function messages(): array
    {
        return [
            'slug.unique'       => 'نامک باید منحصر به فرد باشد',
            'title_fa.required' => 'نام فارسی باید وارد شود',
            'title_en.required' => 'نام انگلیسی باید وارد شود',
            'slug.required'     => 'نامک باید وارد شود',
            'slug.min'          => 'نامک باید بیشتر از 3 کاراکتر باشد',
            'slug.max'          => 'نامک باید کمتر از 150 کاراکتر باشد',
            'title_fa.min'      => 'نام فارسی باید بیشتر از 3 کاراکتر باشد',
            'title_fa.max'      => 'نام فارسی باید کمتر از 255 کاراکتر باشد',
            'title_en.min'      => 'نام انگلیسی باید بیشتر از 3 کاراکتر باشد',
            'title_en.max'      => 'نام انگلیسی باید کمتر از 255 کاراکتر باشد',
            'type.required'     => 'نوع باید انتخاب شود',
            'status.required'   => 'وضعیت باید انتخاب شود',
            'type.in'           => 'نوع باید یکی از مقادیر مجاز باشد',
            'status.in'         => 'وضعیت باید یکی از مقادیر مجاز باشد',
        ];
    }
}
