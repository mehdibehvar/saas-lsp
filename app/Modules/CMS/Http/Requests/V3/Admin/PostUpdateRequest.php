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
use App\Modules\CMS\Enums\PostStatus;
use App\Modules\CMS\Enums\PostType;
use Illuminate\Validation\Rule;

/**
 * Request class for handling post update validation in the CMS Admin API.
 *
 * This class validates the request data for updating an existing post in the CMS system.
 * It ensures all required fields are present and properly formatted according to the business rules.
 *
 * @author Behnam Moradi
 */
class PostUpdateRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed> Array of validation rules
     *
     * Rules include:
     * - slug: Must be unique (except for current post), at least 3 characters
     * - wp_slug: Required, at least 3 characters
     * - content: Required, at least 3 characters
     * - type: Must be one of the defined PostType enum values
     * - creator_id: Must exist in users table
     * - author_id: Must exist in users table
     * - title: Required, at least 3 characters
     * - status: Must be one of the defined PostStatus enum values
     */
    public function rules()
    {
        return [
            'slug'       => ['required', 'string', 'min:3', Rule::unique('cms_posts', 'slug')->ignore($this->route('id'))->whereNull('deleted_at')],
            'wp_slug'    => 'required|string|min:3',
            'content'    => 'required|string|min:3',
            'type'       => ['required', 'in:' . implode(',', array_column(PostType::cases(), 'value'))],
            'creator_id' => 'required|exists:users,id',
            'author_id'  => 'required|exists:users,id',
            'title'      => 'required|string|min:3',
            'status'     => ['required', 'in:' . implode(',', array_column(PostStatus::cases(), 'value'))],
        ];
    }

    /**
     * Get custom validation error messages.
     *
     * Provides Persian (Farsi) language error messages for validation failures.
     *
     * @return array<string, string> Array of custom error messages
     */
    public function messages()
    {
        return [
            'slug.required'       => 'نامک نمی تواند خالی باشد',
            'slug.min'            => 'نامک باید حداقل 3 کاراکتر باشد',
            'slug.unique'         => 'نامک تکراری است',
            'wp_slug.required'    => 'نامک نمی تواند خالی باشد',
            'content.required'    => 'متن نمی تواند خالی باشد',
            'content.min'         => 'متن باید حداقل 3 کاراکتر باشد',
            'type.required'       => 'نوع نمی تواند خالی باشد',
            'creator_id.required' => 'کاربر ایجاد کننده نمی تواند خالی باشد',
            'author_id.required'  => 'کاربر نمی تواند خالی باشد',
            'title.required'      => 'عنوان نمی تواند خالی باشد',
            'title.min'           => 'عنوان باید حداقل 3 کاراکتر باشد',
            'status.required'     => 'وضعیت نمی تواند خالی باشد',
        ];
    }
}
