<?php

namespace App\Modules\LMS\QC\Validators\Review;

use App\Core\General\Contracts\EntityValidator;

class EditReviewValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'comment' => 'required|min:20',
            'rate' => 'required|numeric',
            'criticism' => 'nullable',
            'status' => 'required|numeric',
            'audio_url' => 'required|url',
            'video_url' => 'required|url',
        ];
    }
}
