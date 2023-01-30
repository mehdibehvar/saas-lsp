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
            'title' => 'required|string',
            'slug' => 'required|string',
            'starts_at' => 'required|date',
            'sale_starts_at' => 'nullable|date',
            'access_type' => 'required|numeric',
            'category_id' => 'required',
            'pre_reqs' => 'nullable|numeric',
            'tags' => 'nullable|array',
            'gift_products' => 'nullable|array',
            'estimated_time' => 'nullable|numeric',
            'price' => 'required|integer|min:0',
            'banner_file' => 'nullable|file',
            'catalogue_file' => 'nullable|file',
            'status' => 'required|numeric',
            'prepayment' => 'nullable|numeric',
            'installment_count' => 'nullable|numeric',
            'demo_items' => 'nullable|array',
            'is_on_sale' => 'nullable|boolean',
            'interviewer_ids' => 'nullable|array',
            'requires_crm' => 'nullable|boolean',
            'teacher1_id' => 'required',
            'teacher1_share' => 'required|integer|min:0',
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
