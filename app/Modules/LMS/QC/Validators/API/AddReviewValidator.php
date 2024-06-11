<?php

namespace App\Modules\LMS\QC\Validators\API;

use App\Core\General\Contracts\EntityValidator;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Services\UserProductService;
use Illuminate\Support\Facades\Auth;

class AddReviewValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'product_id' => 'required|exists:lms_products,id',
            'item_id' => 'required|exists:lms_product_items,id',
            'rate' => 'nullable|numeric',
            'type' => 'nullable|string',
            'comment' => 'nullable|string:min:3',
        ];
    }

    public function hasCustomError(): bool
    {
        $userProductService = new UserProductService();
        $user = Auth::user();

        if (!$userProductService->getEnrollment(Product::find($this->requestData['product_id']), $user)
            && !$userProductService->getEnrollment(ProductItem::find($this->requestData['item_id']), $user)
        ) {
            $this->setError('برای ثبت نظر باید دانشجوی این دوره باشید.');

            return true;
        }

        return false;
    }
}
