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

use App\Modules\CMS\Enums\SeriesStatus;
use App\Modules\CMS\Enums\SeriesType;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Form request for updating a content series.
 *
 * This class handles the validation of series update requests, ensuring all
 * required fields are present and properly formatted. It validates series
 * attributes including titles, slug, type, status, and optional fields.
 */
class UpdateSeriesRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool Always returns true as authorization is handled elsewhere
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, string> Validation rules for series update
     */
    public function rules(): array
    {
        return [
            'slug'        => 'required|string|max:255',
            'title_fa'    => 'required|string|min:3|max:255',
            'title_en'    => 'required|string|min:3|max:255',
            'type'        => 'required|string|in:' . implode(',', array_column(SeriesType::cases(), 'value')),
            'description' => 'nullable|string|min:10',
            'status'      => 'required|string|in:' . implode(',', array_column(SeriesStatus::cases(), 'value')),
        ];
    }

    /**
     * Get custom validation error messages.
     *
     * Provides Persian (Farsi) language error messages for validation failures.
     *
     * @return array<string, string> Custom error messages in Persian
     */
    public function messages(): array
    {
        return [
            'slug.required'     => 'اسلاگ الزامی است',
            'title_fa.required' => 'عنوان فارسی الزامی است',
            'title_en.required' => 'عنوان انگلیسی الزامی است',
            'type.required'     => 'نوع سری الزامی است',
            'type.in'           => 'نوع سری نامعتبر است',
            'status.required'   => 'وضعیت الزامی است',
            'status.in'         => 'وضعیت نامعتبر است',
            'title_fa.min'      => 'عنوان فارسی باید حداقل 3 کاراکتر باشد',
            'title_en.min'      => 'عنوان انگلیسی باید حداقل 3 کاراکتر باشد',
            'description.min'   => 'توضیحات باید حداقل 10 کاراکتر باشد',
        ];
    }
}
