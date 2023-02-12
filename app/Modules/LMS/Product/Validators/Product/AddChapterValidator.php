<?php

namespace App\Modules\LMS\Product\Validators\Product;

use App\Core\General\Contracts\EntityValidator;
use App\Modules\LMS\Product\Enums\ProductItemType;

class AddChapterValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'type' => 'required',
            'title' => 'required|string|min:5',
            'description' => 'required|string',
        ];
    }

    public function hasCustomError(): bool
    {
        if (!in_array($this->requestData['type'], [
            ProductItemType::Chapter->value,
            ProductItemType::Heading->value,
            ProductItemType::Assessment->value,
            ProductItemType::Contest->value
        ])) {
            $this->setError('نوع وارد شده نامعتبر است');
            return true;
        }

        return false;
    }
}
