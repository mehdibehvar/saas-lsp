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

namespace App\Modules\Shop\Http\Transformers\V3\Client;

use App\Core\Attribute\Http\Transformers\V3\Client\AttributeTransformer;
use App\Core\Attribute\Http\Transformers\V3\Client\AttributeValueTransformer;
use App\Modules\Shop\Entities\Variant;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Item;

class VariantTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
        'product',
    ];

    protected array $defaultIncludes = [
        'attribute',
        'value',
    ];

    public function includeProduct(Variant $variant): Item
    {
        return $this->item($variant->product, new ProductTransformer($this->request));
    }

    public function includeAttribute(Variant $variant): Item
    {
        return $this->item($variant->attribute, new AttributeTransformer($this->request));
    }

    public function includeValue(Variant $variant): Item
    {
        return $this->item($variant->value, new AttributeValueTransformer($this->request));
    }
}
