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

class ProductItemImportChapterRequest extends BaseRequest
{
    public function rules()
    {
        $productTable     = (new Product())->getTable();
        $productItemTable = (new ProductItem())->getTable();

        return [
            'product_id' => ['required', "exists:{$productTable},id"],
            'chapters'   => ['required', 'array'],
            'chapters.*' => ['required', 'integer', "exists:{$productItemTable},id"],
        ];
    }

    public function attributes()
    {
        return [
            'product_id' => 'شناسه‌ محصول',
            'chapters'   => 'سرفصل‌ها',
            'chapters.*' => 'سرفصل‌ها',
        ];
    }
}
