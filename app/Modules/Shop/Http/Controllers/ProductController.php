<?php

namespace App\Modules\Shop\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Term\Entities\Term;
use App\Core\Term\Enums\TermType;
use App\Modules\Shop\DTOs\CreateOrUpdateProductDTO;
use App\Modules\Shop\Entities\Product;
use App\Modules\Shop\Enums\ProductStatus;
use App\Modules\Shop\Http\Filters\ProductFilter;
use App\Modules\Shop\Validators\CreateOrUpdateProductValidator;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ProductController extends Controller
{

    public function list(Request $request)
    {
        $product = Product::first();
        $products = (new ProductFilter)
            ->select(['*'])
            ->search($request->get('s'))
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
        $category = Term::findOrFail($request->get('category_id'));
        if ($request->ajax()) {
            return JsonResponse::json('', 200, [
                'category' => $category,
                'attributes' => $category->attributes()->with('values')->get()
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
        return JsonResponse::success('محصول با موفقیت ذخیره شد.');
    }

    public function edit(Product $product, Request $request)
    {
        if ($request->ajax()) {
            $product = $product->load('category', 'brand');
            $attributes = $product->attributes = $product->attributes()->get()->map(function ($m) {
                return [
                    'attribute_id' => $m->id,
                    'value_id' => $m->pivot->value_id
                ];
            });
            $product->recommended_products = Product::whereIn('id', $product->recommended_products)->with('category')->get();
            $values = [];
            $product->images = [];
            foreach ($attributes as $attribute) {
                $values[$attribute['attribute_id']] = $attribute['value_id'];
            }
            $product->attributes = $values;
            return JsonResponse::json('', 200, [
                'product' => $product,
                'attributes' => $product->category->attributes()->with('values')->get(),
            ]);
        }
        $statuses = ProductStatus::persianListWithLabelValues();
        $storageApiKey = generateStorageJWTToken(auth()->id());
        return WebResponse::view('modules.shop.product.form-edit', get_defined_vars());
    }


    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->back();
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
}
