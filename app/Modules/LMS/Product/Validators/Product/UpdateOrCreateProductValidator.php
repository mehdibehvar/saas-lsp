<?php

namespace App\Modules\LMS\Product\Validators\Product;

use App\Core\General\Contracts\EntityValidator;
use App\Core\Platform\Entities\Setting;
use Carbon\Carbon;
use App\Modules\LMS\Product\DTOs\UpdateProductDTO;
use App\Modules\LMS\Product\Enums\ProductAccessType;
use App\Modules\LMS\Product\Enums\ProductStatus;
use App\Modules\LMS\Product\Enums\ProductType;

class UpdateOrCreateProductValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'type' => 'required|numeric',
            'title' => 'required|string',
            'age_range' => 'required|in:all,kids,adult',
            'support_type' => 'required|in:no-support,forum,ticketing,ticketing-and-forum',
            'lms_product_supertype' => 'required|string',
            'slug' => 'required|string',
            'starts_at' => 'required|date',
            'sale_starts_at' => 'nullable|date',
            'access_type' => 'required|numeric',
            'category_id' => 'required|numeric',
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
            'is_on_sale' => 'nullable|in:on',
            'interviewer_ids' => 'nullable|array',
            'requires_crm' => 'nullable|in:on',
            'teachers' => 'required|array',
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

        if (Carbon::parse($this->requestData['starts_at'])->lt(Carbon::now())) {
            $this->setError('تاریخ انتشار باید جلو تر از تاریخ کنونی باشد');
            return true;
        }

        if (Carbon::parse($this->requestData['sale_starts_at'])->lt(Carbon::now())) {
            $this->setError('تاریخ شروع فروش باید جلو تر از تاریخ کنونی باشد');
            return true;
        }

        $lmsProductSupertype = Setting::where('key', 'product_product_lms_product_supertype')->first();
        if ($lmsProductSupertype) {
            $options = json_decode(str_replace('\r', '', $lmsProductSupertype->options ?? ''), true);
            if (!in_array($this->requestData['lms_product_supertype'], array_flip($options))) {
                $this->setError('سوپر تایپ محصولات آموزشی انتخاب شده نادرست است');
                return true;
            }
        }else{
            $this->setError('سوپر تایپ محصولات آموزشی را از بخش تنطیمات فعال کنید');
            return true;
        }

        return false;
    }

    public function asDTO(): UpdateProductDTO
    {
        return UpdateProductDTO::fromRequest($this->all());
    }
}
