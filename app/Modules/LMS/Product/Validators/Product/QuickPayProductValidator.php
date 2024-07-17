<?php

namespace App\Modules\LMS\Product\Validators\Product;

use App\Core\General\Contracts\EntityValidator;
use App\Modules\LMS\Product\Services\ProductQuickPayService;

class QuickPayProductValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'quick_pay_link' => 'nullable|string',
        ];
    }

    public function hasCustomError(): bool
    {
        if ($this->requestData['quick_pay_link'] && ! ProductQuickPayService::validate($this->requestData['quick_pay_link'])) {
            $this->setError('لینک‌های پرداخت به درستی ارسال نشده است.');
            return true;
        }
        return false;
    }
}
