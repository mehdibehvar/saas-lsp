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
            'slug.required'          => 'نامک نمی تواند خالی باشد',
            'slug.min'               => 'نامک باید حداقل 3 کاراکتر باشد',
            'slug.unique'            => 'نامک تکراری است',
            'content.required'       => 'متن نمی تواند خالی باشد',
            'content.min'            => 'متن باید حداقل 3 کاراکتر باشد',
            'type.required'          => 'نوع نمی تواند خالی باشد',
            'type.in'                => 'نوع مقاله نامعتبر است',
            'creator_id.required'    => 'کاربر ایجاد کننده نمی تواند خالی باشد',
            'creator_id.exists'      => 'کاربر ایجاد کننده معتبر نیست',
            'author_id.required'     => 'نویسنده نمی تواند خالی باشد',
            'author_id.exists'       => 'نویسنده انتخاب شده معتبر نیست',
            'post_title.required'    => 'عنوان نمی تواند خالی باشد',
            'post_title.min'         => 'عنوان باید حداقل 3 کاراکتر باشد',
            'status.required'        => 'وضعیت نمی تواند خالی باشد',
            'status.in'              => 'وضعیت نامعتبر است',
            'deadline.date'          => 'فرمت تاریخ ددلاین نامعتبر است',
            'category_ids.array'     => 'فرمت دسته‌بندی‌ها نامعتبر است',
            'category_ids.*.exists'  => 'دسته‌بندی انتخاب شده معتبر نیست',
            'tag_ids.array'          => 'فرمت برچسب‌ها نامعتبر است',
            'tag_ids.*.exists'       => 'برچسب انتخاب شده معتبر نیست',
            'persona_ids.array'      => 'فرمت پرسوناها نامعتبر است',
            'persona_ids.*.exists'   => 'پرسونای انتخاب شده معتبر نیست',
            'main_category.exists'   => 'دسته‌بندی انتخاب شده معتبر نیست',
            'main_category.required' => 'انتخاب دسته‌بندی اصلی الزامی است',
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
