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
use App\Modules\CMS\Enums\PostType;
use Illuminate\Validation\Rule;

/**
 * Form request for validating post creation requests.
 *
 * This class handles the validation of post creation requests in the CMS module.
 * It extends the BaseRequest class and implements custom validation rules and messages
 * for creating new posts.
 */
class PostStoreRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the post creation request.
     *
     * @return array<string, mixed> Array of validation rules
     */
    public function rules()
    {
        return [
            'slug'       => ['required', 'string', 'min:3', Rule::unique('cms_posts')->whereNull('deleted_at')],
            'wp_slug'    => 'required',
            'content'    => 'required|string|min:3',
            'type'       => ['required', 'in:' . implode(',', array_column(PostType::cases(), 'value'))],
            'creator_id' => ['required', 'exists:users,id'],
            'author_id'  => ['required', 'exists:users,id'],
            'title'      => 'required|string|min:3',
        ];
    }

    /**
     * Get custom validation error messages.
     *
     * Provides Persian (Farsi) error messages for validation failures.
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
        ];
    }
}
