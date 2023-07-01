<?php

namespace App\Modules\LMS\QC\Validators\Review;

use App\Core\General\Contracts\EntityValidator;
use App\Modules\LMS\Enrollment\Entities\Enrollment;

class CreateNewReviewValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'user_id' => 'required|exists:users,id',
            'product_id' => 'required|exists:lms_products,id',
            'comment' => 'nullable|string|min:20',
            'rate' => 'required|numeric|min:1|max:5',
            'audio_url' => 'nullable|url',
            'video_url' => 'nullable|url',
        ];
    }

    public function hasCustomError(): bool
    {
        if (!Enrollment::exists($this->requestData['user_id'], $this->requestData['product_id'])) {
            $this->setError('این کاربر در دوره ثبت نام نیست');

            return true;
        }

        return false;
    }
}
