<?php

namespace App\Modules\LMS\QC\Validators\API;

use App\Core\General\Contracts\EntityValidator;
use App\Core\User\Facades\UserService;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use Illuminate\Http\Request;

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
        $productItem = ProductItem::find($this->requestData['item_id']);

        $enrollmentExists = Enrollment::exists(UserService::userId(), $this->requestData['product_id'], (new Product())->getMorphClass());
        if($productItem->type != ProductItemType::Chapter){
            $chapterEnrollmentExists = Enrollment::exists(UserService::userId(), $productItem->parent_id, (new ProductItem())->getMorphClass());
        }else{
            $chapterEnrollmentExists = Enrollment::exists(UserService::userId(), $this->requestData['item_id'], (new ProductItem())->getMorphClass());
        }

        if (!$enrollmentExists && !$chapterEnrollmentExists) {
            $this->setError('برای ثبت نظر باید دانشجوی این دوره باشید.');

            return true;
        }

        return false;
    }
}
