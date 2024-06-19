<?php

declare(strict_types=1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\Shop\Http\Controllers;

use App\Core\Attachment\Entities\Attachment;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Services\Contracts\MediaService;
use App\Core\Term\Entities\Term;
use App\Modules\Shop\DTOs\CreateOrUpdateProductDTO;
use App\Modules\Shop\Entities\Product;
use App\Modules\Shop\Enums\ProductStatus;
use App\Modules\Shop\Http\Filters\ProductFilter;
use App\Modules\Shop\Utility\ProductUtility;
use App\Modules\Shop\Validators\CreateOrUpdateProductValidator;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ProductController extends Controller
{
    public function __construct(
        private MediaService $mediaService
    )
    {
    }

    public function list(Request $request)
    {
        $product = Product::first();
        $products = (new ProductFilter())
            ->select()
            ->search($request->get('s'))
            ->byCategory($request)
            ->byHasInventory($request)
            ->whereNotIn('id', $request->get('nti'))
            ->with(['category', 'variants', 'images.attachment'])
            ->withCount('cartItemsPaid')
            ->latest()
            ->paginate();

        if ($request->filled('category')) {
            $category = Term::findOrFail($request->get('category'));
        }

        return WebResponse::view('modules.shop.product.list', get_defined_vars());
    }

    public function add(Request $request)
    {
        Term::findOrFail($request->get('category_id'));
        $statuses = ProductStatus::persianListWithLabelValues();

        return WebResponse::view('modules.shop.product.form-add', compact('statuses'));
    }

    public function save(Request $request)
    {
        $saveProductValidator = CreateOrUpdateProductValidator::validateOrFail($request->all());
        $productDTO = CreateOrUpdateProductDTO::fromRequest($saveProductValidator->validated());
        if (!$request->filled('product_id')) {
            $product = Product::create($productDTO->getCreationData());

            if ($productDTO->getUniqueId()) {
                $this->mediaService->assignToModel(new AssignMediaToModelDTO(
                    uniqueId: $productDTO->getUniqueId(),
                    entityId: $product->id,
                    entityType: $product->getMorphClass()
                ));
            }
        }
        if ($request->filled('product_id')) {
            $product = Product::find($request->get('product_id'));
            $product->update($productDTO->getUpdateData());
        }
        ProductUtility::syncAttributes($product, $request);
        ProductUtility::syncImages($product, $request);
        ProductUtility::syncVariants($product, $request);
        ProductUtility::syncAdditives($product, $request);
        ProductUtility::syncRecommendedProducts($product, $request);

        return JsonResponse::success('محصول با موفقیت ذخیره شد.');
    }

    public function edit(Product $product, Request $request)
    {
        $statuses = ProductStatus::persianListWithLabelValues();
        return WebResponse::view('modules.shop.product.form-edit', compact('statuses', 'product'));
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

    public function getForSelect(Request $request)
    {
        $searchKey = $request->get('s');
        $key = $request->get('key', 'id');
        $value = $request->get('value', 'title_fa');

        $data = (new ProductFilter())
            ->select(["{$key} as key", "{$value} as value"])
            ->search($searchKey)
            ->latest()
            ->paginate($request->get('p', config('pagination.default_per_page')));

        return JsonResponse::success('', compact('data'));
    }
}
