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
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function list(Request $request)
    {
        $products = (new ProductFilter)
            ->select(['*'])
            ->search($request->get('s'))
            ->latest()
            ->paginate();

        return WebResponse::view('modules.shop.product.list', get_defined_vars());
    }

    public function add(Request $request)
    {
        $statuses = ProductStatus::persianListWithLabelValues();
        $storageApiKey = generateStorageJWTToken(auth()->id());
        return WebResponse::view('modules.shop.product.form-add', get_defined_vars());
    }


    public function save(Request $request)
    {
        $saveProductValidator = CreateOrUpdateProductValidator::validateOrFail($request->all());
        $productDTO = CreateOrUpdateProductDTO::fromRequest($saveProductValidator->validated());
        if ($request->filled('attribute_id')) {
            $attribute = Product::find($request->get('product_id'));
            $attribute->update($productDTO->getUpdateData());
        } else {
            $attribute = Product::create($productDTO->getCreationData());
        }

        //$attribute->categories()->sync($request->get('categories'));
        return JsonResponse::success('محصول با موفقیت ذخیره شد.');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('shop::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        //
    }
}
