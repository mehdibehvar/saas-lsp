<?php

namespace App\Modules\LMS\Enrollment\Validators;

use App\Core\General\Contracts\EntityValidator;

class EnrollGiftsValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'src_product_id' => 'required|exists:lms_products,id',
            'target_product_id' => 'required|exists:lms_products,id',
            'check' => 'required|in:on',
        ];
    }

    protected function prepareForValidation(): void
    {
        if (isset($this->requestData['src_product_id'])){
            $this->requestData['src_product_id'] = str_replace('lms_products,', '', $this->requestData['src_product_id']);
        }
        if (isset($this->requestData['target_product_id'])) {
            $this->requestData['target_product_id'] = str_replace('lms_products,', '', $this->requestData['target_product_id']);
        }
    }

    protected function messages(): array
    {
        return [
            'check.required' => 'تیک `از اهدای این دوره به دانشجویان انتخابی مطمئن هستم` الزامی است.'
        ];
    }

    protected function attributes(): array
    {
        return [
            'src_product_id' => 'هدیه به دانشجوبان دوره',
            'target_product_id' => 'هدیه دوره',
        ];
    }
}
