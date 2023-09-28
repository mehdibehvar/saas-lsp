<?php

namespace App\Modules\LMS\Product\Validators\Product;

use App\Core\General\Contracts\EntityValidator;

class DeleteProductValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'delete_code' => 'required',
            'delete_code_confirmation' => 'required',
        ];
    }

    public function hasCustomError(): bool
    {
        if ($this->requestData['delete_code'] != $this->requestData['delete_code_confirmation']) {
            $this->setError('کد حذف نادرست وارد شده است');
            return true;
        }
        return false;
    }
}
