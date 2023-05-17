<?php

namespace App\Modules\LMS\Product\Validators\Product;

use App\Core\General\Contracts\EntityValidator;

class UploadIntroVideoValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'file' => 'required',
            'title' => 'required|string|min:3',
            'description' => 'nullable|min:3',
        ];
    }

    public function hasCustomError(): bool
    {
        $file = json_decode($this->requestData['file'], true);
        if (!in_array($file['extension'] ?? '', ['mp4'])) {
            $this->setError('فرمت فایل باید mp4 باشد');

            return true;
        }
        return false;
    }
}
