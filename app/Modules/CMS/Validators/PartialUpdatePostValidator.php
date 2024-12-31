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

namespace App\Modules\CMS\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Modules\CMS\Enums\PostType;
use Illuminate\Validation\Rule;

class PartialUpdatePostValidator extends EntityValidator
{
    public function rules(): array
    {
        $validPostsTypes = collect(PostType::cases())->pluck('value')->toArray();

        return [
            'title'         => 'nullable|min:2',
            'slug'          => ['nullable', Rule::unique('cms_posts', 'slug')->ignore($this->requestData['id'])],
            'type'          => ['nullable', Rule::in($validPostsTypes)],
            'content'       => 'nullable',
            'thumbnail'     => 'nullable', // max 20mb filesize
            'media'         => 'nullable|mimes:mp3,mp4|max:200000', // max 200mb filesize
            'media_name'    => 'required_with:media',
            'tags'          => 'nullable|exists:core_terms,id',
            'categories'    => 'nullable|exists:core_terms,id',
            'main_category' => 'nullable|exists:core_terms,id',
            'vocabulary_fa' => 'nullable|string|max:100',
            'vocabulary_en' => 'nullable|string|max:100',
            // TODO meta data
        ];
    }

    public function messages(): array
    {
        return [
            'title.min'                => 'عنوان باید حداقل 2 کاراکتر باشد.',
            'slug.unique'              => 'عنوان انتخاب شده قبلا انتخاب شده است.',
            'type.in'                  => 'نوع پست مورد نظر یافت نشد.',
            'media.mimes'              => 'فایل مدیا باید mp3 یا mp4 باشد.',
            'media.max'                => 'حجم فایل مدیا باید کمتر از 200 مگابایت باشد.',
            'media_name.required_with' => 'نام فایل مدیا باید وارد شود.',
            'tags.exists'              => 'تگ مورد نظر یافت نشد.',
            'categories.exists'        => 'دسته مورد نظر یافت نشد.',
            'main_category.exists'     => 'دسته اصلی مورد نظر یافت نشد.',
            'vocabulary_fa.max'        => 'متن فارسی باید حداکثر 100 کاراکتر باشد.',
            'vocabulary_en.max'        => 'متن انگلیسی باید حداکثر 100 کاراکتر باشد.',
        ];
    }
}
