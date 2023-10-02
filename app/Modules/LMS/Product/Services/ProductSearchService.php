<?php

namespace App\Modules\LMS\Product\Services;

use App\Modules\LMS\Product\Http\Filters\ProductItemsFilter;
use App\Modules\LMS\Product\Http\Filters\ProductsFilter;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductSearchService
{
    private ProductsFilter $productsFilter;
    private ProductItemsFilter $productItemsFilter;

    public function __construct(private Request $request)
    {
        $this->productsFilter = new ProductsFilter();
        $this->productItemsFilter = new ProductItemsFilter();
    }

    public function result(): array
    {
        return $this->search();
    }

    private function search(): array
    {
        $methods = $this->request->all();

        foreach ($methods as $method => $value) {
            $method = Str::camel($method);
            if (method_exists($this, $method)) {
                $this->{$method}();
            }
        }

        return array_merge($this->parsePaginatedProductData(), $this->parsePaginatedProductItemsData());
    }

    /*Product related methods*/
    private function productSearchKeyword()
    {
        $this->productsFilter->search($this->request->get('product_search_keyword'));
    }

    private function productSupertype()
    {
        $this->productsFilter->superType($this->request->get('product_supertype'));
    }

    private function productOnSale()
    {
        if ($this->request->get('product_on_sale')) {
            $this->productsFilter->onSale();
        }
    }

    private function productOrderBy()
    {
        $this->productsFilter->orderBy(
            ($this->request->get('product_order_by') ?? 'created_at'),
            ($this->request->get('product_order_dir') ?? 'asc')
        );
    }


    /*Product Item related methods*/

    private function productItemSearchKeyword()
    {
        $this->productItemsFilter->search($this->request->get('product_item_search_keyword'));
    }

    private function productItemSupertype()
    {
        $this->productItemsFilter->superType($this->request->get('product_item_supertype'));
    }

    private function productItemType()
    {
        $this->productItemsFilter->type($this->request->get('product_item_type'));
    }

    private function productItemWithChapter()
    {
        $this->productItemsFilter->chapters(($this->request->get('product_item_with_chapter') ?? false));
    }

    private function productItemOrderBy()
    {
        $this->productItemsFilter->orderBy(
            ($this->request->get('product_item_order_by') ?? 'created_at'),
            ($this->request->get('product_item_order_dir') ?? 'asc')
        );
    }

    private function parsePaginatedProductData(): array
    {
        $products = $this->productsFilter->paginate($this->request->get('per_page') ?? 3)->items();

        $productsAsArray = [];
        foreach ($products as $product) {
            $product = $product->toArray();
            $product['item_type'] = 'product';
            $productsAsArray[] = $product;
        }

        return $productsAsArray;
    }

    private function parsePaginatedProductItemsData(): array
    {
        $productItems = $this->productItemsFilter->paginate($this->request->get('per_page') ?? 2)->items();

        $productItemsAsArray = [];
        foreach ($productItems as $item) {
            $item = $item->toArray();
            $item['item_type'] = 'product_item';
            $productItemsAsArray[] = $item;
        }

        return $productItemsAsArray;
    }
}
