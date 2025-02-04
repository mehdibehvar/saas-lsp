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

namespace App\Modules\LMS\Product\Http\Requests\V3\Admin;

use App\Http\Requests\BaseRequest;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use Illuminate\Validation\Rule;

class ProductItemUpdateRequest extends BaseRequest
{
    public function rules()
    {
        $productTable     = (new Product())->getTable();
        $productItemTable = (new ProductItem())->getTable();

        return [
            'product_id'    => ['sometimes', 'required', "exists:{$productTable},id"],
            'parent_id'     => ['sometimes', 'nullable', "exists:{$productItemTable},id"],
            'type'          => ['sometimes', 'required', Rule::enum(ProductItemType::class)],
            'title'         => ['sometimes', 'required', 'string', 'max:255'],
            'description'   => ['sometimes', 'nullable', 'string'],
            'order'         => ['sometimes', 'required', 'numeric', 'min:1'],
            'payload'       => ['sometimes', 'required', 'array'],
            'is_demo'       => ['sometimes', 'required', 'boolean'],
            'is_wrapper'    => ['sometimes', 'required', 'boolean'],
            'published_at'  => ['sometimes', 'nullable', 'date'],
            'scheduled_for' => ['sometimes', 'date', 'after_or_equal:tomorrow'],
        ];
    }

    public function attributes()
    {
        return [
            'product_id'    => 'شناسه محصول',
            'parent_id'     => 'شناسه سرفصل',
            'type'          => 'نوع',
            'title'         => 'عنوان',
            'description'   => 'توضیحات',
            'order'         => 'ترتیب‌بندی',
            'payload'       => 'دیتا',
            'is_demo'       => 'دمو',
            'is_wrapper'    => 'رپر',
            'published_at'  => 'انتشار',
            'scheduled_for' => 'تاریخ انتشار',
        ];
    }
}
