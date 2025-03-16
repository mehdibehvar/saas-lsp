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

use App\Core\Persona\Entities\Persona;
use App\Core\Term\Entities\Term;
use App\Core\User\Entities\User;
use App\Http\Requests\BaseRequest;
use App\Modules\CMS\Entities\Post;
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
        $termTable    = (new Term())->getTable();
        $personaTable = (new Persona())->getTable();
        $userTable    = (new User())->getTable();
        $postTable    = (new Post())->getTable();

        return [
            'slug'           => ['sometimes', 'string', 'min:3', Rule::unique($postTable, 'slug')->ignore($this->route('id'))->whereNull('deleted_at')],
            'wp_slug'        => ['nullable', 'string', 'min:3'],
            'content'        => ['nullable', 'string', 'min:3'],
            'type'           => ['sometimes', 'in:' . implode(',', array_column(PostType::cases(), 'value'))],
            'author_id'      => ['sometimes', 'exists:' . $userTable . ',id'],
            'post_title'     => ['sometimes', 'string', 'min:3'],
            'status'         => ['sometimes', 'in:' . implode(',', array_column(PostStatus::cases(), 'value'))],
            'is_featured'    => ['boolean'],
            'deadline'       => ['nullable', 'date'],
            'category_ids'   => ['array'],
            'category_ids.*' => ['exists:' . $termTable . ',id'],
            'main_category'  => ['sometimes', 'exists:' . $termTable . ',id'],
            'tag_ids'        => ['array'],
            'tag_ids.*'      => ['exists:' . $termTable . ',id'],
            'persona_ids'    => ['array'],
            'persona_ids.*'  => ['exists:' . $personaTable . ',id'],
            'vocabulary_en'  => ['nullable', 'string'],
            'vocabulary_fa'  => ['nullable', 'string'],
            'seo'            => ['array'],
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
            'slug.required'           => 'اسلاگ الزامی است و نمی‌تواند خالی باشد',
            'slug.min'                => 'اسلاگ باید حداقل ۳ کاراکتر باشد',
            'slug.unique'             => 'این اسلاگ قبلاً استفاده شده است، لطفاً اسلاگ دیگری انتخاب کنید',
            'slug.string'             => 'اسلاگ باید به صورت متن باشد',
            'wp_slug.min'             => 'اسلاگ وردپرس باید حداقل ۳ کاراکتر باشد',
            'wp_slug.string'          => 'اسلاگ وردپرس باید به صورت متن باشد',
            'content.required'        => 'متن مقاله الزامی است و نمی‌تواند خالی باشد',
            'content.min'             => 'متن مقاله باید حداقل ۳ کاراکتر باشد',
            'content.string'          => 'متن مقاله باید به صورت متن باشد',
            'type.in'                 => 'نوع مقاله انتخاب شده نامعتبر است، لطفاً یکی از انواع مجاز را انتخاب کنید',
            'type.sometimes'          => 'نوع مقاله در صورت ارسال باید معتبر باشد',
            'author_id.exists'        => 'نویسنده انتخاب شده در سیستم وجود ندارد',
            'author_id.sometimes'     => 'شناسه نویسنده در صورت ارسال باید معتبر باشد',
            'post_title.sometimes'    => 'عنوان مقاله در صورت ارسال باید معتبر باشد',
            'post_title.string'       => 'عنوان مقاله باید به صورت متن باشد',
            'post_title.min'          => 'عنوان مقاله باید حداقل ۳ کاراکتر باشد',
            'status.in'               => 'وضعیت انتخاب شده نامعتبر است، لطفاً یکی از وضعیت‌های مجاز را انتخاب کنید',
            'status.sometimes'        => 'وضعیت مقاله در صورت ارسال باید معتبر باشد',
            'is_featured.boolean'     => 'مقدار ویژه بودن مقاله باید به صورت بولین (درست/نادرست) باشد',
            'deadline.date'           => 'فرمت تاریخ ددلاین نامعتبر است، لطفاً یک تاریخ معتبر وارد کنید',
            'deadline.nullable'       => 'تاریخ ددلاین می‌تواند خالی باشد',
            'category_ids.array'      => 'دسته‌بندی‌ها باید به صورت آرایه ارسال شوند',
            'category_ids.*.exists'   => 'یکی از دسته‌بندی‌های انتخاب شده در سیستم وجود ندارد',
            'main_category.exists'    => 'دسته‌بندی اصلی انتخاب شده در سیستم وجود ندارد',
            'main_category.sometimes' => 'دسته‌بندی اصلی در صورت ارسال باید معتبر باشد',
            'tag_ids.array'           => 'برچسب‌ها باید به صورت آرایه ارسال شوند',
            'tag_ids.*.exists'        => 'یکی از برچسب‌های انتخاب شده در سیستم وجود ندارد',
            'persona_ids.array'       => 'پرسوناها باید به صورت آرایه ارسال شوند',
            'persona_ids.*.exists'    => 'یکی از پرسوناهای انتخاب شده در سیستم وجود ندارد',
            'vocabulary_en.nullable'  => 'واژگان انگلیسی می‌تواند خالی باشد',
            'vocabulary_en.string'    => 'واژگان انگلیسی باید به صورت متن باشد',
            'vocabulary_fa.nullable'  => 'واژگان فارسی می‌تواند خالی باشد',
            'vocabulary_fa.string'    => 'واژگان فارسی باید به صورت متن باشد',
            'seo.array'               => 'اطلاعات سئو باید به صورت آرایه ارسال شود',
            'seo.title.max'           => 'عنوان سئو نمی‌تواند بیشتر از ۶۰ کاراکتر باشد',
            'seo.description.max'     => 'توضیحات سئو نمی‌تواند بیشتر از ۱۶۰ کاراکتر باشد',
            'seo.canonical.url'       => 'آدرس canonical باید یک URL معتبر باشد',
            'seo.robots.in'           => 'مقدار robots باید یکی از مقادیر مجاز باشد',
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
