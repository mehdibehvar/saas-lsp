<?php

namespace App\Modules\Shop\Http\Controllers;

use App\Core\Attachment\Entities\Attachment;
use App\Core\GalleryImage\Entities\GalleryImage;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Term\Entities\Term;
use App\Modules\Shop\DTOs\CreateOrUpdateProductDTO;
use App\Modules\Shop\Entities\Product;
use App\Modules\Shop\Entities\Variant;
use App\Modules\Shop\Enums\ProductStatus;
use App\Modules\Shop\Http\Filters\ProductFilter;
use App\Modules\Shop\Validators\CreateOrUpdateProductValidator;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{

    public function list(Request $request)
    {
        $product = Product::first();
        $products = (new ProductFilter)
            ->select(['*'])
            ->search($request->get('s'))
            ->whereNotIn('id', $request->get('nti'))
            ->with(['category'])
            ->latest()
            ->paginate();

        if ($request->ajax()) {
            return JsonResponse::json('', 200, [
                'products' => $products,
            ]);
        }
        return WebResponse::view('modules.shop.product.list', get_defined_vars());
    }

    public function add(Request $request)
    {
        $categoryId = $request->get('category_id');
        $category = Term::findOrFail($categoryId);
        $allInEffectiveAttributes = $this->getAllAttributesForCategory($category, $categoryId,false);
        $allEffectiveAttributes = $this->getAllAttributesForCategory($category, $categoryId);
        if ($request->ajax()) {
            return JsonResponse::json('', 200, [
                'category' => $category,
                'attributes' => $allInEffectiveAttributes,
                'effective_attribute' => $allEffectiveAttributes->first(),
            ]);
        }
        $statuses = ProductStatus::persianListWithLabelValues();
        $storageApiKey = generateStorageJWTToken(auth()->id());
        return WebResponse::view('modules.shop.product.form-add', get_defined_vars());
    }


    public function save(Request $request)
    {
        $saveProductValidator = CreateOrUpdateProductValidator::validateOrFail($request->all());
        $productDTO = CreateOrUpdateProductDTO::fromRequest($saveProductValidator->validated());
        if ($request->filled('product_id')) {
            $product = Product::find($request->get('product_id'));
            $product->update($productDTO->getUpdateData());
        } else {
            $product = Product::create($productDTO->getCreationData());
        }
        $this->syncAttributes($product, $request);
        $this->syncImages($product, $request);
        $this->syncVariants($product, $request);

        return JsonResponse::success('محصول با موفقیت ذخیره شد.');
    }

    public function edit(Product $product, Request $request)
    {
        if ($request->ajax()) {
            $product = $product->load('category', 'brand', 'galleryImages', 'variants.attribute', 'variants.value');
            $attributes = $product->attributes = $product->attributes()->get()->map(function ($m) {
                return [
                    'attribute_id' => $m->id,
                    'value_id' => $m->pivot->value_id
                ];
            });
            $product->recommended_products = Product::whereIn('id', $product->recommended_products)->with('category')->get();
            $values = [];
            foreach ($attributes as $attribute) {
                $values[$attribute['attribute_id']] = $attribute['value_id'];
            }
            $product->attributes = $values;

            $allInEffectiveAttributes = $this->getAllAttributesForCategory($product->category, $product->category_id,false);
            $allEffectiveAttributes = $this->getAllAttributesForCategory($product->category, $product->category_id);
            return JsonResponse::json('', 200, [
                'product' => $product,
                'attributes' => $allInEffectiveAttributes,
                'effective_attribute' => $allEffectiveAttributes->first(),
            ]);
        }
        $statuses = ProductStatus::persianListWithLabelValues();
        $storageApiKey = generateStorageJWTToken(auth()->id());
        return WebResponse::view('modules.shop.product.form-edit', get_defined_vars());
    }


    public function delete(Product $product)
    {
        $product->delete();
        return JsonResponse::success('محصول با موفقیت حذف شد.');
    }

    public function images(Request $request)
    {
        $attachment = Attachment::createOrUpdate($request->get('file'));
        return JsonResponse::success('تصویر با موفقیت ذخیره شد.', [
            'attachment' => $attachment,
            'is_main' => false,
        ]);
    }

    private function syncAttributes(Product $product, Request $request)
    {
        $data = [];
        foreach ($request->get('attributes') as $key => $value) {
            if (!is_null($value)) {
                $data[$key] = ['value_id' => $value];
            }
        }
        $product->attributes()->sync($data);
    }

    public function syncImages(Product $product, Request $request)
    {
        $images = $request->get('gallery_images') ?? [];
        $currentIds = $product->galleryImages()->get()->pluck('id')->toArray();
        $newIds = collect($images)->pluck('id')->toArray();
        $diffIds = array_diff($currentIds, $newIds);
        GalleryImage::destroy($diffIds);
        foreach ($images as $image) {
            if (!isset($image['id'])) {
                $galleryImage = $product->galleryImages()->create([
                    'attachment_id' => $image['attachment']['id'],
                    'is_main' => $image['is_main'],
                ]);
            } else {
                $galleryImage = GalleryImage::find($image['id']);
                $galleryImage->is_main = (bool)$image['is_main'];
                $galleryImage->save();
            }
        }
    }

    public function syncVariants(Product $product, Request $request)
    {
        $variants = $request->get('variants') ?? [];
        $currentIds = $product->variants()->get()->pluck('id')->toArray();
        $newIds = collect($variants)->pluck('id')->toArray();
        $diffIds = array_diff($currentIds, $newIds);
        Variant::destroy($diffIds);
        foreach ($variants as $variant) {
            $data = [
                'attribute_id' => $variant['attribute_id'],
                'attribute_value_id' => $variant['attribute_value_id'],
                'price' => $variant['price'],
                'price_percent' => $variant['price_percent'],
                'min_buy' => $variant['min_buy'],
                'max_buy' => $variant['max_buy']
            ];
            if (!isset($variant['id'])) {
                $product->variants()->create($data);
            } else {
                $v = Variant::find($variant['id']);
                $v->update($data);
            }
        }
    }

    private function getAllAttributesForCategory($category, $categoryId,$isEffectiveInPrice = true)
    {
        $attributes = $category->attributes()
            ->with('values')
            ->where('is_effective_in_price', $isEffectiveInPrice)
            ->get();

        // Recursively get attributes from parent categories
        if ($category->parent_id) {
            $parentCategory = Term::find($category->parent_id);
            $parentAttributes = $this->getAllAttributesForCategory($parentCategory, $categoryId);
            $attributes = $attributes->concat($parentAttributes);
        }

        return $attributes;
    }
}
