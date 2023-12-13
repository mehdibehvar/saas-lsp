<?php

namespace App\Modules\Shop\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Modules\Shop\Enums\ProductStatus;
use Illuminate\Validation\Rule;

class CreateOrUpdateProductValidator extends EntityValidator
{
    public function rules(): array
    {
        $validProductStatus = collect(ProductStatus::cases())->pluck('value')->toArray();
        return [
            'title_fa' => 'required|string|max:100',
            'title_en' => 'nullable|string|max:100',
            'slug' => [
                'required',
                'regex:/^[A-Za-z0-9.-]+$/',
                $this->get('product_id') !== null ? Rule::unique('shop_products')->ignore($this->get('product_id')) : Rule::unique('shop_products'),
            ],
            'status' => ['required', Rule::in($validProductStatus)],
            'brand' => 'nullable',
            'brand.id' => 'nullable|exists:org_organizations,id',
            'category' => 'required',
            'category.id' => 'required|exists:core_terms,id',
            'short_description' => 'nullable|string',
            'long_description' => 'required',
            'recommended_products' => 'nullable|array',
            'recommended_products.*.id' => 'nullable|exists:shop_products,id',
            'gallery_images' => 'nullable',
        ];
    }
}
