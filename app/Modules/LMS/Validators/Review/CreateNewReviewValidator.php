<?php

namespace Modules\LMS\Validators\Review;

use Core\Contracts\EntityValidator;
use Modules\LMS\Entities\Enrollment\Enrollment;

class CreateNewReviewValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'user_id' => 'required|exists:users,id',
            'product_id' => 'required|exists:products,id',
            'comment' => 'nullable|string|min:20',
            'rate' => 'required|numeric',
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
