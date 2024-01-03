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

namespace App\Modules\LMS\Product\Http\Transformers\V3\Client;

use App\Modules\LMS\Product\Enums\ProductType;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;

class ProductTypeTransformer extends BaseTransformer
{
    public function transform($model): null|array|Collection
    {
        return ProductType::casesWithName($model);
    }
}
