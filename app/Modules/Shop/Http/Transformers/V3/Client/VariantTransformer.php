<?php

namespace App\Modules\Shop\Http\Transformers\V3\Client;

use App\Core\Attribute\Http\Transformers\V3\Client\AttributeTransformer;
use App\Core\Attribute\Http\Transformers\V3\Client\AttributeValueTransformer;
use App\Core\Comment\Http\Transformers\V3\Client\CommentTransformer;
use App\Core\Term\Http\Transformers\V3\Client\TermTransformer;
use App\Core\User\Http\Transformers\V3\Client\UserTransformer;
use App\Modules\CMS\Entities\Post;
use App\Modules\Shop\Entities\Product;
use App\Modules\Shop\Entities\Variant;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;

class VariantTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
        'product'
    ];
    protected array $defaultIncludes = [
        'attribute',
        'value'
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
