<?php

namespace App\Modules\LMS\Product\Validators\Product;

use App\Core\General\Contracts\EntityValidator;
use App\Core\Platform\Entities\Setting;
use App\Modules\LMS\Product\Enums\ProductCycleDays;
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
            'support_type' => 'required|in:no-support,ticketing',
            'supertype' => 'required|string',
            'slug' => 'required|string',
            'starts_at' => 'required|date',
            'free_access' => 'required|array',
            'category_id' => 'nullable|numeric',
            'pre_reqs' => 'nullable|numeric',
            'tags' => 'nullable|array',
            'gift_products' => 'nullable|array',
            'estimated_time' => 'nullable|numeric',
            'price' => 'required|integer|min:0',
            'status' => 'required|numeric',
            'prepayment' => 'nullable|numeric',
            'installment_count' => 'nullable|numeric',
            'demo_items' => 'nullable|numeric',
            'is_on_sale' => 'nullable|in:on',
            'interviewer_ids' => 'nullable|array',
            'teachers' => 'nullable|array',
            'stream_service' => 'nullable|string',
            'stream_id' => 'nullable|string',
            'is_downloadable' => 'required|in:on',
            'required_interview' => 'required|in:on',
            'sale_days' => 'required|numeric',
            'cycle_days' => 'required|array',
//            'banner_file' => 'nullable|file',
//            'catalogue_file' => 'nullable|file',
        ];
    }

    public function hasCustomError(): bool
    {
        if (!ProductType::tryFrom($this->requestData['type'])) {
            $this->setError('نوع محصول نامعتبر میباشد');
            return true;
        }

        if (!ProductCycleDays::tryFrom($this->requestData['cycle_days'][0])) {
            $this->setError('چرخه زمانی برگزاری نامعتبر میباشد');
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

        $lmsProductSupertype = Setting::where('key', 'product_product_lms_product_supertype')->first();
        if ($lmsProductSupertype) {
            $options = $lmsProductSupertype->options ?? [];
            if (!in_array($this->requestData['supertype'], array_flip($options))) {
                $this->setError('سوپر تایپ محصولات آموزشی انتخاب شده نادرست است');
                return true;
            }
        } else {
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
