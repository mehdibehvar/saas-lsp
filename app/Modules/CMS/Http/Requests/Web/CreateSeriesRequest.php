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

namespace App\Modules\CMS\Http\Requests\Web;

use App\Http\Requests\BaseRequest;
use App\Modules\CMS\Enums\SeriesStatus;
use App\Modules\CMS\Enums\SeriesType;

/**
 * Form Request for creating a new content series.
 *
 * This class handles validation rules and messages for series creation.
 * It extends BaseRequest to maintain consistent request handling across the application.
 */
class CreateSeriesRequest extends BaseRequest
{
    /**
     * Get the validation rules for series creation.
     *
     * Defines the validation rules for all fields required to create a new series:
     * - slug: Must be unique and string
     * - titles: Required in both Persian and English
     * - type: Must be one of the predefined SeriesType values
     * - status: Must be one of the predefined SeriesStatus values
     * - description and thumbnail: Optional string fields
     *
     * @return array<string, string> Array of validation rules
     */
    public function rules(): array
    {
        return [
            'slug'            => 'required|string|unique:cms_series,slug',
            'title_fa'        => 'required|max:255|string',
            'title_en'        => 'required|max:255|string',
            'type'            => 'required|string|in:' . implode(',', array_column(SeriesType::cases(), 'value')),
            'description'     => 'nullable|string',
            'thumbnail'       => 'nullable|string',
            'status'          => 'required|string|in:' . implode(',', array_column(SeriesStatus::cases(), 'value')),
            'media_unique_id' => 'nullable|string',
        ];
    }

    /**
     * Get custom error messages for validation failures.
     *
     * Provides Persian language error messages for validation failures.
     * Messages are customized for each validation rule to provide clear feedback.
     *
     * @return array<string, string> Array of custom error messages
     */
    public function messages(): array
    {
        return [
            'slug.required'     => 'نامک سری الزامی است.',
            'slug.unique'       => 'این اسلاگ قبلاً استفاده شده است',
            'title_fa.required' => 'عنوان فارسی سری الزامی است.',
            'title_en.required' => 'عنوان انگلیسی سری الزامی است.',
            'type.required'     => 'نوع سری الزامی است',
            'type.in'           => 'نوع سری نامعتبر است',
            'status.required'   => 'وضعیت الزامی است',
            'status.in'         => 'وضعیت نامعتبر است',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * Defines Persian language labels for form fields to be used in error messages.
     * These attributes replace the field names in generated error messages.
     *
     * @return array<string, string> Array of custom field attributes
     */
    public function attributes(): array
    {
        return [
            'slug'        => 'نامک',
            'title_fa'    => 'عنوان فارسی',
            'title_en'    => 'عنوان انگلیسی',
            'type'        => 'نوع',
            'description' => 'توضیحات',
            'thumbnail'   => 'تصویر',
            'status'      => 'وضعیت',
        ];
    }
}
