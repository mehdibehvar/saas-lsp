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

namespace App\Modules\Shop\Http\Controllers\API\V3\Admin;

use App\Http\Controllers\BaseAdminAPIController;
use App\Modules\Shop\Http\Transformers\V3\Admin\ProductTransformer;
use App\Modules\Shop\Repositories\ProductRepository;

class ProductController extends BaseAdminAPIController
{
    public function __construct(
        protected ProductTransformer $productTransformer,
    ) {
        parent::__construct(resolve(ProductRepository::class), resolve(ProductTransformer::class));
    }
}
