<?php

namespace App\Modules\LMS\Enrollment\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\Entities\Product;

class EnrollFreelyValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'product_id' => 'required|exists:lms_products,id',
            'user_id' => 'required|exists:users,id',
            'pay_amount' => 'nullable|numeric',
            'description' => 'required|min:10',
            'check' => 'required',
        ];
    }

    public function hasCustomError(): bool
    {
        if (Enrollment::exists($this->requestData['user_id'][0], $this->requestData['product_id'][0])) {
            $product = Product::find($this->requestData['product_id'][0]);
            $this->setError("این کاربر قبلا در دوره {$product->title} ثبت نام شده است.");

            return true;
        }

        return false;
    }
}
