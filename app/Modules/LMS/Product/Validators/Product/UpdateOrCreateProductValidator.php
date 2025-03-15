<?php

namespace App\Modules\LMS\Product\Validators\Product;

use App\Core\General\Contracts\EntityValidator;
use App\Core\SuperType\Entities\SuperType;
use App\Modules\LMS\Faculty\Enums\FacultyLevel;
use App\Modules\LMS\Faculty\Enums\FacultyType;
use App\Modules\LMS\Product\Enums\ProductCycleDays;
use App\Modules\LMS\Product\Enums\ProductLandingType;
use App\Modules\LMS\Product\Enums\ProductStreamService;
use App\Modules\LMS\Product\DTOs\ProductDTO;
use App\Modules\LMS\Product\Enums\ProductStatus;
use App\Modules\LMS\Product\Enums\ProductType;

class UpdateOrCreateProductValidator extends EntityValidator
{
    public function rules(): array
    {
        $facultyLevels = implode(',', array_column(FacultyLevel::cases(), 'value'));
        $facultyTypes = implode(',', array_column(FacultyType::cases(), 'value'));
        $landingTypes = implode(',', array_column(ProductLandingType::cases(), 'value'));

        return [
            'product_id' => 'nullable|numeric|exists:lms_products,id',
            'type' => 'required|numeric',
            'title' => 'required|string',
            'age_range' => 'required|in:all,kids,adult',
            'support_type' => 'required|in:no-support,ticketing',
            'persona_ids' => 'nullable|array',
            'supertype' => 'nullable|numeric',
            'slug' => 'required|string',
            'custom_landing' => 'nullable|string',
            'landing_type' => 'required|in:'.$landingTypes,
            'external_screen_url' => 'nullable|string',
            'starts_at' => 'required|date',
            'free_access' => 'nullable|array',
            'categories' => 'required|numeric',
            'pre_reqs' => 'nullable',
            'gift_products' => 'nullable',
            'tags' => 'required|array',
            'estimated_time' => 'nullable|numeric',
            'duration_hours' => 'nullable|numeric',
            'price' => 'required|integer|min:0',
            'status' => 'required|numeric',
            'prepayment' => 'nullable|numeric',
            'installment_count' => 'nullable|numeric',
            'demo_items' => 'nullable|numeric',
            'is_on_sale' => 'nullable|in:on',
            'dont_list' => 'nullable|in:on',
            'interviewer_ids' => 'nullable|array',
            'stream_service' => 'nullable|string',
            'stream_id' => 'required_if:stream_service,' . ProductStreamService::Kavimo->value . '',
            'use_streaming' => 'nullable|in:true,false',
            'required_interview' => 'nullable|in:on',
            'required_adviser' => 'in:on',
            'sale_days' => 'required|numeric',
            'cycle_days' => 'required|numeric',
            'faculty_id' => 'required|array',
            'faculty_id.*' => 'required|numeric',
            'faculty_type' => 'required|array',
            'faculty_type.*' => 'required|numeric|in:'.$facultyTypes,
            'faculty_level' => 'required|array',
            'faculty_level.*' => 'required|numeric|in:'.$facultyLevels,
            'faculty_share' => 'required|array',
            'faculty_share.*' => 'required|numeric|min:0|max:100',
            'faculty_is_main' => 'required|array',
            'faculty_is_main.*' => 'required|numeric',
            'community_id' => 'nullable|numeric|exists:support_communities,id',
        ];
    }

    protected function attributes(): array
    {
        return [
            'faculty_id' => 'مدرس',
            'faculty_share' => 'سهم مدرس',
            'faculty_share.*' => 'سهم مدرس',
        ];
    }

    public function hasCustomError(): bool
    {
        if (!ProductType::tryFrom($this->requestData['type'])) {
            $this->setError('نوع محصول نامعتبر میباشد');
            return true;
        }

        if (!ProductCycleDays::tryFrom($this->requestData['cycle_days'])) {
            $this->setError('چرخه زمانی برگزاری نامعتبر میباشد');
            return true;
        }

        if (!ProductStatus::tryFrom($this->requestData['status'])) {
            $this->setError('وضعیت محصول نامعتبر میباشد');
            return true;
        }

        if (isset($this->requestData['supertype'])) {
            $lmsProductSupertype = SuperType::lms();
            if ($lmsProductSupertype) {
                $options = $lmsProductSupertype->pluck('id')->toArray() ?? [];
                if (!in_array($this->requestData['supertype'], $options)) {
                    $this->setError('سوپر تایپ محصولات آموزشی انتخاب شده نادرست است');
                    return true;
                }
            } else {
                $this->setError('سوپر تایپ محصولات آموزشی را از بخش تنطیمات فعال کنید');
                return true;
            }
        }

        if (array_sum($this->requestData['faculty_share']) > 100) {
            $this->setError('مجموع سهم‌های مدرس نباید بیشتر از 100 شود');
            return true;
        }

        if (array_sum($this->requestData['faculty_is_main']) < 1) {
            $this->setError('یکی از مدرسین باید به عنوان مدرس اصلی انتخاب شود');
            return true;
        }

        return false;
    }

    public function asDTO(): ProductDTO
    {
        return ProductDTO::fromRequest($this->all());
    }

    protected function prepareForValidation(): void
    {
        $length = count($this->requestData['faculty_id']);
        $this->requestData['faculty_share'] = array_slice($this->requestData['faculty_share'], 0, $length);
        $this->requestData['faculty_type'] = array_slice($this->requestData['faculty_type'], 0, $length);
        $this->requestData['faculty_level'] = array_slice($this->requestData['faculty_level'], 0, $length);
        $this->requestData['faculty_is_main'] = array_slice($this->requestData['faculty_is_main'], 0, $length);
    }
}
