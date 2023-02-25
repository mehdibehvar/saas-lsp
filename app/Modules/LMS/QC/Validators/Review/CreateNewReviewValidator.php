<?php

namespace App\Modules\LMS\QC\Validators\Review;

use App\Core\General\Contracts\EntityValidator;
use App\Modules\LMS\Enrollment\Entities\Subscription;

class CreateNewReviewValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'user_id' => 'required|exists:users,id',
            'product_id' => 'required|exists:lms_products,id',
            'comment' => 'nullable|string|min:20',
            'rate' => 'required|numeric',
            'audio_url' => 'nullable|url',
            'video_url' => 'nullable|url',
        ];
    }

    public function hasCustomError(): bool
    {
        if (!Subscription::exists($this->requestData['user_id'][0], $this->requestData['product_id'][0])) {
            $this->setError('این کاربر در دوره ثبت نام نیست');

            return true;
        }

        $this->requestData['user_id'] = $this->requestData['user_id'][0];
        $this->requestData['product_id'] = $this->requestData['product_id'][0];

        return false;
    }
}
