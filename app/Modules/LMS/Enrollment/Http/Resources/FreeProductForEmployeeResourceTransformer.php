<?php

namespace App\Modules\LMS\Enrollment\Http\Resources;

use App\Http\Resources\BaseResourceTransformer;

class FreeProductForEmployeeResourceTransformer extends BaseResourceTransformer
{
    public function transform(): array
    {
        $product = $this->resource->toArray();

        $product['color'] = $this->resource->color != "" ? $this->resource->color : config('product.default_product_color');
        $product['banner_url_class'] = empty($this->resource->banner_url) ? config('product.default_product_banner_url_class') : '';
        $product['banner_url'] = !empty($this->resource->banner_url) ? $this->resource->banner_url : config('product.default_product_banner_url');

        return $product;
    }
}
