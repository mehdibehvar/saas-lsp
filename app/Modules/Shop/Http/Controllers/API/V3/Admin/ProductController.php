<?php

namespace App\Modules\Shop\Http\Controllers\API\V3\Admin;

use App\Core\Attribute\Enums\AttributeTemplate;
use App\Core\Attribute\Http\Transformers\V3\Admin\AttributeTransformer;
use App\Core\Attribute\Repositories\AttributeRepository;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\Term\Http\Transformers\V3\Client\TermTransformer;
use App\Core\Term\Repositories\TermRepository;
use App\Http\Controllers\BaseAdminAPIController;
use App\Modules\Shop\Entities\Product;
use App\Modules\Shop\Enums\ProductStatus;
use App\Modules\Shop\Http\Transformers\V3\Admin\ProductCreateTransformer;
use App\Modules\Shop\Http\Transformers\V3\Admin\ProductEditTransformer;
use App\Modules\Shop\Http\Transformers\V3\Admin\ProductTransformer;
use App\Modules\Shop\Repositories\ProductRepository;
use App\Modules\Shop\Repositories\VariantRepository;
use Illuminate\Http\Request;

class ProductController extends BaseAdminAPIController
{
    public function __construct(
        protected VariantRepository        $variantRepository,
        protected TermRepository           $termRepository,
        protected AttributeRepository      $attributeRepository,
        protected AttributeTransformer     $attributeTransformer,
        protected ProductTransformer       $productTransformer,
        protected ProductEditTransformer   $productEditTransformer,
        protected ProductCreateTransformer $productCreateTransformer,
        protected TermTransformer          $termTransformer,
    )
    {
        parent::__construct(resolve(ProductRepository::class), resolve(ProductTransformer::class));
    }

    public function create(Request $request)
    {
        $category = $this->termRepository->find($request->get('category_id'));

        $nonEffectiveAttr = $this->attributeRepository
            ->getAllAttributesForCategory(
                $category,
                isEffectiveInPrice: false,
                template: AttributeTemplate::Attribute->value
            );

        $effectiveAttr = $this->attributeRepository->getAllAttributesForCategory($category);

        $additivesAttr = $this->attributeRepository
            ->getAllAttributesForCategory(
                $category,
                isEffectiveInPrice: false,
                template: AttributeTemplate::Additive->value
            );

        $this->productTransformer->pushKeyValue('category', $category, $this->termTransformer);
        $this->productTransformer->pushKeyValue('attributes', $nonEffectiveAttr, $this->attributeTransformer);
        $this->productTransformer->pushKeyValue('effective_attribute', $effectiveAttr->first(), $this->attributeTransformer);
        $this->productTransformer->pushKeyValue('additives', $additivesAttr, $this->attributeTransformer);
        $this->productTransformer->pushKeyValue('storage_api_key', generateStorageJWTToken(auth()->id()));

        return $this->response->success($this->productCreateTransformer->transformOne([])->toArray());
    }


    public function edit($id, Request $request)
    {
        $product = $this->repository->find($id);
        $product = $product->load(
            'category',
            'brand',
            'galleryImages',
            'variants.attribute',
            'variants.value'
        );
        $attributes = $product->attributes = $product->attributes()->get()->map(static function ($m) {
            return [
                'attribute_id' => $m->id,
                'value_id' => $m->pivot->value_id,
            ];
        });
        $additives = $product->additives = $product->additives()->get()->map(static function ($m) {
            return [
                'attribute_id' => $m->id,
            ];
        });
        $additiveValues = [];
        $values = [];
        foreach ($attributes as $attribute) {
            $values[$attribute['attribute_id']] = $attribute['value_id'];
        }
        foreach ($additives as $additive) {
            $additiveValues[$additive['attribute_id']] = [$additive['attribute_id']];
        }
        $product->attributes = $values;
        $product->additives = $additiveValues;

        $nonEffectiveAttr = $this->attributeRepository
            ->getAllAttributesForCategory(
                $product->category,
                isEffectiveInPrice: false,
                template: AttributeTemplate::Attribute->value
            );
        $effectiveAttr = $this->attributeRepository->getAllAttributesForCategory($product->category);
        $additivesAttr = $this->attributeRepository
            ->getAllAttributesForCategory(
                $product->category,
                isEffectiveInPrice: false,
                template: AttributeTemplate::Additive->value
            );

        $this->productEditTransformer->pushKeyValue('product',$product,$this->productTransformer);
        $this->productEditTransformer->pushKeyValue('attributes', $nonEffectiveAttr, $this->attributeTransformer);
        $this->productEditTransformer->pushKeyValue('effective_attribute', $effectiveAttr->first(), $this->attributeTransformer);
        $this->productEditTransformer->pushKeyValue('additives', $additivesAttr, $this->attributeTransformer);
        $this->productEditTransformer->pushKeyValue('storage_api_key', generateStorageJWTToken(auth()->id()));

        return $this->response->success($this->productEditTransformer->transformOne([])->toArray());
    }
}
