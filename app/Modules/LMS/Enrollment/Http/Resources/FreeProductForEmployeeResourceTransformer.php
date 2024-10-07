<?php

namespace App\Modules\LMS\Enrollment\Http\Resources;

use App\Http\Resources\BaseResourceTransformer;

class FreeProductForEmployeeResourceTransformer extends BaseResourceTransformer
{
    public function transform(): array
    {
        $product = $this->resource->toArray();

        $product['color'] = $this->resource->color != "" ? $this->resource->color : config('product.default_product_color');
        $product['banner_class'] = empty($this->resource->banner) ? config('product.default_product_banner_url_class') : '';
        $product['banner'] = !empty($this->resource->banner) ? $this->resource->banner : config('product.default_product_banner_url');

        return $product;
    }
}
