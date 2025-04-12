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
            'author_id.exists'      => 'متاسفانه کاربری با این شناسه پیدا نشد. لطفاً شناسه صحیح کاربر را وارد کنید.',
            'user_code.exists'      => 'متاسفانه کاربری با این کد وجود ندارد. لطفاً کد کاربر را بررسی کنید.' ,
            'author_email.required' => 'لطفاً ایمیل خود را وارد کنید. این فیلد الزامی است.',
            'author_email.email'    => 'لطفاً یک ایمیل معتبر وارد کنید.',
            'author_email.string'   => 'ایمیل باید به صورت متن باشد. لطفاً دوباره امتحان کنید.',
            'author_name.required'  => 'لطفاً نام خود را وارد کنید. این فیلد الزامی است.',
            'author_name.min'       => 'نام شما باید حداقل ۳ کاراکتر داشته باشد. لطفاً یک نام کامل‌تر وارد کنید.',
            'author_name.string'    => 'نام باید به صورت متن باشد. لطفاً دوباره امتحان کنید.',
            'content.required'      => 'لطفاً محتوای دیدگاه خود را وارد کنید. این فیلد الزامی است.',
            'content.string'        => 'محتوای دیدگاه باید به صورت متن باشد. لطفاً دوباره امتحان کنید.',
            'content.min'           => 'محتوای دیدگاه باید حداقل ۳ کاراکتر داشته باشد. لطفاً محتوای بیشتری وارد کنید.',
            'status.in'             => 'وضعیت انتخاب‌شده نامعتبر است. لطفاً یکی از گزینه  ‌های معتبر را انتخاب کنید.',
            'parent_id.exists'      => 'دیدگاهی که برای آن پاسخ ارسال شده است. وجود ندارد یا حذف شده است.',
            'rate.min'              => 'امتیاز باید حداقل ۰ باشد. لطفاً یک امتیاز معتبر وارد کنید.',
            'rate.max'              => 'امتیاز باید حداکثر ۵ باشد. لطفاً امتیاز خود را در محدوده مجاز وارد کنید.',
        ];
    }
}