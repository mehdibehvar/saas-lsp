<?php

namespace App\Modules\LMS\Validators\Enrollment;

use App\Core\General\Contracts\EntityValidator;
use App\Modules\LMS\Entities\Enrollment\Enrollment;
use App\Modules\LMS\Entities\Product\Product;

class EnrollFreelyValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'product_id' => 'required|exists:products,id',
            'user_id' => 'required|exists:users,id',
            'description' => 'required|min:10',
            'check' => 'required',
        ];
    }

    public function hasCustomError(): bool
    {
        if (Enrollment::exists($this->requestData['user_id'], $this->requestData['product_id'])) {
            $product = Product::find($this->requestData['product_id']);
            $this->setError("این کاربر قبلا در دوره {$product->title} ثبت نام شده است.");

            return true;
        }

        return false;
    }
}
