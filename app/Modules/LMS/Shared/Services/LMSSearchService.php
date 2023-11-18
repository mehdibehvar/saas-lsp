<?php

namespace App\Modules\LMS\Shared\Services;

use App\Core\General\Contracts\Search;
use App\Exceptions\LSPInvalidData;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;

class LMSSearchService extends Search
{
    private array $entities = [
        'product' => Product::class,
        'productItem' => ProductItem::class,
    ];

    public function __construct(string $entityName, private readonly string $search)
    {
        $this->entityName = $entityName;
        if (!isset($this->entities[lcfirst($entityName)])) {
            throw new LSPInvalidData('Entity is invalid');
        }

        $this->query = $this->entities[$entityName]::query();

        $this->searchParams = explode('|', $this->search);

        $this->searchableFields = [
            'product' => ['id', 'type', 'supertype', 'age_range', 'slug', 'title'],
            'productItem' => ['id', 'type', 'title', 'description']
        ];
    }

    public function search(): array
    {
        $this->{$this->entityName}();

        return $this->query->get()->toArray();
    }


    private function product(): void
    {
        foreach ($this->searchParams as $param) {
            $this->ifParamIsFieldAndValue($param);
            $this->ifParamIsSingleSearch($param);
            $this->ifParamsIfBetween($param);
            $this->ifParamIsGreaterThan($param);
            $this->ifParamIfLowerThan($param);
        }
    }


    private function productItem(): void
    {
        foreach ($this->searchParams as $param) {
            $this->ifParamIsFieldAndValue($param);
            $this->ifParamIsSingleSearch($param);
            $this->ifParamsIfBetween($param);
            $this->ifParamIsGreaterThan($param);
            $this->ifParamIfLowerThan($param);
        }
    }
}
