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

namespace App\Core\Comment\Validators;

use App\Core\Comment\Enums\CommentStatus;
use App\Core\General\Contracts\EntityValidator;
use Illuminate\Validation\Rule;

/**
 * Class CreateCommentValidator.
 *
 * Validator for creating new comments in the system.
 * Handles validation of comment data including author information,
 * content, status, and parent relationships.
 */
class CreateCommentValidator extends EntityValidator
{
    /**
     * Get the validation rules that apply to the comment creation.
     *
     * @return array The validation rules for creating a comment
     */
    public function rules(): array
    {
        $validStatus = collect(CommentStatus::cases())->pluck('value')->toArray();

        return [
            'author_id'    => ['nullable', Rule::exists('users', 'id')],
            'user_code'    => ['nullable', Rule::exists('users', 'code')],
            'author_email' => ['required', 'string', 'email'],
            'author_name'  => ['required', 'string', 'min:3'],
            'content'      => ['required', 'string', 'min:3'],
            'meta'         => ['nullable'],
            'status'       => ['nullable', Rule::in($validStatus)],
            'parent_id'    => ['nullable', Rule::exists('core_comments', 'id')],
            'ip'           => ['nullable', 'ip'],
            'rate'         => ['nullable', 'numeric', 'min:0', 'max:5'],
        ];
    }

    /**
     * Get the custom error messages for validation failures.
     *
     * @return array Custom error messages in Persian language
     */
    public function messages(): array
    {
        return [
            'author_id.exists'      => 'کاربری با این شناسه وجود ندارد',
            'user_code.exists'      => 'کاربری با این کد وجود ندارد',
            'author_email.required' => 'ایمیل الزامی است',
            'author_email.email'    => 'ایمیل معتبر نیست',
            'author_email.string'   => 'ایمیل باید به صورت متنی باشد',
            'author_name.required'  => 'نام الزامی است',
            'author_name.min'       => 'نام حداقل 3 کاراکتر باید داشته باشد',
            'author_name.string'    => 'نام باید به صورت متنی باشد',
            'content.required'      => 'محتوا کامنت الزامی است',
            'content.string'        => 'محتوا باید به صورت متنی باشد',
            'content.min'           => 'محتوا حداقل 3 کاراکتر باید داشته باشد',
            'status.in'             => 'وضعیت معتبر نیست',
            'parent_id.exists'      => 'کامنت والد (ریپلای شونده) معتبر نیست',
            'rate.min'              => 'امتیاز کامنت حداقل باید 0 انتخاب شود',
            'rate.max'              => 'امتیاز کامنت حداکثر باید 5 انتخاب شود',
        ];
    }
}
