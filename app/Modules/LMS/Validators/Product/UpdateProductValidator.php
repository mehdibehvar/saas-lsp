<?php

namespace Modules\LMS\Validators\Product;

use Core\Contracts\EntityValidator;
use Modules\LMS\DTOs\UpdateProductDTO;
use Modules\LMS\Enums\ProductAccessType;
use Modules\LMS\Enums\ProductStatus;
use Modules\LMS\Enums\ProductType;

class UpdateProductValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'type' => 'required|numeric',
            'access_type' => 'required|numeric',
            'status' => 'required|numeric',
            'title' => 'required|string',
            'slug' => 'required|string',
            'category_id' => 'required',
            'price' => 'required|integer|min:0',
            'teacher1_id' => 'required',
            'teacher1_share' => 'required|integer|min:0',
            'starts_at' => 'required|date',
        ];
    }

    public function hasCustomError(): bool
    {
        if (!ProductType::tryFrom($this->requestData['type'])) {
            $this->setError('نوع محصول نامعتبر میباشد');
            return true;
        }

        if (!ProductAccessType::tryFrom($this->requestData['access_type'])) {
            $this->setError('نوع دسترسی نامعتبر میباشد');
            return true;
        }

        if (!ProductStatus::tryFrom($this->requestData['status'])) {
            $this->setError('وضعیت محصول نامعتبر میباشد');
            return true;
        }

        return false;
    }

    public function asDTO(): UpdateProductDTO
    {
        return UpdateProductDTO::fromRequest($this->all());
    }
}
