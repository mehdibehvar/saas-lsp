<?php

namespace Modules\LMS\Validators\Review;

use Core\Contracts\EntityValidator;

class EditReviewValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'comment' => 'required|min:20',
            'rate' => 'required|numeric',
            'criticism' => 'required',
            'status' => 'required|numeric',
            'audio_url' => 'required|url',
            'video_url' => 'required|url',
        ];
    }
}
