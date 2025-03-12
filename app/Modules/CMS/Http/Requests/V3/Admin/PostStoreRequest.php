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
        $termTable    = (new Term())->getTable();
        $personaTable = (new Persona())->getTable();
        $userTable    = (new User())->getTable();
        $postTable    = (new Post())->getTable();

        return [
            'slug'              => ['required', 'string', 'min:3', Rule::unique($postTable, 'slug')->whereNull('deleted_at')],
            'wp_slug'           => ['nullable', 'string', 'min:3'],
            'content'           => ['nullable', 'string', 'min:3'],
            'type'              => ['required', 'in:' . implode(',', array_column(PostType::cases(), 'value'))],
            'creator_id'        => ['exists:' . $userTable . ',id'],
            'author_id'         => ['required', 'exists:' . $userTable . ',id'],
            'post_title'        => ['required', 'string', 'min:3'],
            'status'            => ['required', 'in:' . implode(',', array_column(PostStatus::cases(), 'value'))],
            'is_featured'       => ['boolean'],
            'deadline'          => ['nullable', 'date'],
            'category_ids'      => ['array'],
            'category_ids.*'    => ['exists:' . $termTable . ',id'],
            'main_category'     => ['required', 'exists:' . $termTable . ',id'],
            'tag_ids'           => ['array'],
            'tag_ids.*'         => ['exists:' . $termTable . ',id'],
            'persona_ids'       => ['array'],
            'persona_ids.*'     => ['exists:' . $personaTable . ',id'],
            'vocabulary_en'     => ['nullable', 'string'],
            'vocabulary_fa'     => ['nullable', 'string'],
            'seo'               => ['nullable', 'array'],
            'note'              => ['nullable', 'string', 'min:3'],
            'unique_id'         => ['nullable', 'string', 'size:32'],
            'media_unique_id'   => ['nullable', 'string', 'size:32'],
            'gallery_unique_id' => ['nullable', 'string', 'size:32'],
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
            'slug.required'              => 'نامک الزامی است و نمی‌تواند خالی باشد',
            'slug.min'                   => 'نامک باید حداقل ۳ کاراکتر باشد',
            'slug.unique'                => 'این نامک قبلاً استفاده شده است، لطفاً نامک دیگری انتخاب کنید',
            'slug.string'                => 'نامک باید به صورت متن باشد',
            'wp_slug.min'                => 'نامک وردپرس باید حداقل ۳ کاراکتر باشد',
            'wp_slug.string'             => 'نامک وردپرس باید به صورت متن باشد',
            'wp_slug.nullable'           => 'نامک وردپرس می‌تواند خالی باشد',
            'content.required'           => 'متن مقاله الزامی است و نمی‌تواند خالی باشد',
            'content.min'                => 'متن مقاله باید حداقل ۳ کاراکتر باشد',
            'content.string'             => 'متن مقاله باید به صورت متن باشد',
            'content.nullable'           => 'متن مقاله می‌تواند خالی باشد',
            'type.required'              => 'تعیین نوع مقاله الزامی است',
            'type.in'                    => 'نوع مقاله انتخاب شده نامعتبر است، لطفاً یکی از انواع مجاز را انتخاب کنید',
            'creator_id.required'        => 'تعیین کاربر ایجاد کننده الزامی است',
            'creator_id.exists'          => 'کاربر ایجاد کننده انتخاب شده در سیستم وجود ندارد',
            'author_id.required'         => 'تعیین نویسنده مقاله الزامی است',
            'author_id.exists'           => 'نویسنده انتخاب شده در سیستم وجود ندارد',
            'post_title.required'        => 'عنوان مقاله الزامی است و نمی‌تواند خالی باشد',
            'post_title.min'             => 'عنوان مقاله باید حداقل ۳ کاراکتر باشد',
            'post_title.string'          => 'عنوان مقاله باید به صورت متن باشد',
            'status.required'            => 'تعیین وضعیت مقاله الزامی است',
            'status.in'                  => 'وضعیت انتخاب شده نامعتبر است، لطفاً یکی از وضعیت‌های مجاز را انتخاب کنید',
            'is_featured.boolean'        => 'مقدار ویژه بودن مقاله باید به صورت بولین (درست/نادرست) باشد',
            'deadline.date'              => 'فرمت تاریخ ددلاین نامعتبر است، لطفاً یک تاریخ معتبر وارد کنید',
            'deadline.nullable'          => 'تاریخ ددلاین می‌تواند خالی باشد',
            'category_ids.array'         => 'دسته‌بندی‌ها باید به صورت آرایه ارسال شوند',
            'category_ids.*.exists'      => 'یکی از دسته‌بندی‌های انتخاب شده در سیستم وجود ندارد',
            'main_category.exists'       => 'دسته‌بندی اصلی انتخاب شده در سیستم وجود ندارد',
            'main_category.required'     => 'انتخاب دسته‌بندی اصلی الزامی است',
            'tag_ids.array'              => 'برچسب‌ها باید به صورت آرایه ارسال شوند',
            'tag_ids.*.exists'           => 'یکی از برچسب‌های انتخاب شده در سیستم وجود ندارد',
            'persona_ids.array'          => 'پرسوناها باید به صورت آرایه ارسال شوند',
            'persona_ids.*.exists'       => 'یکی از پرسوناهای انتخاب شده در سیستم وجود ندارد',
            'vocabulary_en.nullable'     => 'واژگان انگلیسی می‌تواند خالی باشد',
            'vocabulary_en.string'       => 'واژگان انگلیسی باید به صورت متن باشد',
            'vocabulary_fa.nullable'     => 'واژگان فارسی می‌تواند خالی باشد',
            'vocabulary_fa.string'       => 'واژگان فارسی باید به صورت متن باشد',
            'seo.nullable'               => 'اطلاعات سئو می‌تواند خالی باشد',
            'seo.array'                  => 'اطلاعات سئو باید به صورت آرایه ارسال شود',
            'note.nullable'              => 'یادداشت می‌تواند خالی باشد',
            'note.string'                => 'یادداشت باید به صورت متن باشد',
            'note.min'                   => 'یادداشت باید حداقل ۳ کاراکتر باشد',
            'unique_id.nullable'         => 'شناسه یکتا می‌تواند خالی باشد',
            'unique_id.string'           => 'شناسه یکتا باید به صورت متن باشد',
            'unique_id.size'             => 'شناسه یکتا باید دقیقاً ۳۲ کاراکتر باشد',
            'media_unique_id.nullable'   => 'شناسه یکتای رسانه می‌تواند خالی باشد',
            'media_unique_id.string'     => 'شناسه یکتای رسانه باید به صورت متن باشد',
            'media_unique_id.size'       => 'شناسه یکتای رسانه باید دقیقاً ۳۲ کاراکتر باشد',
            'gallery_unique_id.nullable' => 'شناسه یکتای گالری می‌تواند خالی باشد',
            'gallery_unique_id.string'   => 'شناسه یکتای گالری باید به صورت متن باشد',
            'gallery_unique_id.size'     => 'شناسه یکتای گالری باید دقیقاً ۳۲ کاراکتر باشد',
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
