<?php

namespace App\Modules\LMS\Product\Validators\Product;

use App\Core\General\Contracts\EntityValidator;

class UploadBannerValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'file' => 'required|mimes:jpg,jpeg,png',
            'title' => 'required|string|min:3',
            'description' => 'nullable|min:3',
        ];
    }

    public function hasCustomError(): bool
    {
        $file = json_decode($this->requestData['file'], true);
        if (!in_array($file['extension'] ?? '', ['jpg', 'jpeg', 'png'])) {
            $this->setError('فرمت فایل باید jpg,jpeg,png باشد');

            return true;
        }
        return false;
    }

}
