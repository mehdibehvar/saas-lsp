<?php

namespace App\Modules\LMS\QC\Validators\API;

use App\Core\General\Contracts\EntityValidator;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\Entities\Product;
use Illuminate\Http\Request;

class AddReviewValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'product_id' => 'required|exists:lms_products,id',
            'item_id' => 'required|exists:lms_product_items,id',
            'rate' => 'required|numeric',
            'type' => 'nullable|string',
            'comment' => 'nullable|string:min:3',
        ];
    }

    public function hasCustomError(): bool
    {
        $user = auth('sanctum')->user();
        if (!Enrollment::exists($user->id, $this->requestData['product_id'], Product::class)) {
            $this->setError('برای ثبت نظر باید دانشجوی این دوره باشید.');

            return true;
        }

        return false;
    }
}
