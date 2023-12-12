<?php

namespace App\Core\Term\Http\Resources\API\V1;

use App\Core\Term\Utilities\TermUtility;
use App\Http\Resources\BaseResourceTransformer;

class TermShopProductTransformer extends BaseResourceTransformer
{

    public function transform(): array
    {
        $term = (array)$this->resource;
        $products = $term['on_sale_shop_products_with_limit'];
        $flatten = TermUtility::flatDescendants($term, "on_sale_shop_products_with_limit", "children_nodes");
        $flatten = collect(array_filter($flatten))->collapse()->toArray();
        $mergedItem = collect(array_merge($products, $flatten))->unique('id')->toArray();
        $term['on_sale_shop_products_with_limit'] =$mergedItem;
        unset($term['children_nodes']);
        return $term;
    }
}
