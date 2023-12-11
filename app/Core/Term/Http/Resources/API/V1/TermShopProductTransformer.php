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
        $mergedItem = array_merge($products, $flatten);
        $term['on_sale_shop_products_with_limit'] = array_filter($mergedItem);
        unset($term['children_nodes']);
        return $term;
    }
}
