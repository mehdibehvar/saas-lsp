<?php

namespace App\Modules\LMS\Product\Validators\Product;

use App\Core\General\Contracts\EntityValidator;

class SetColorValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'icon_single_color' => 'nullable',
            'icon_multi_color' => 'nullable',
            'color' => 'nullable',
        ];
    }

    public function hasCustomError(): bool
    {
        if (!is_null($this->requestData['icon_single_color'] ?? null)) {
            $iconSingleColor = json_decode($this->requestData['icon_single_color'], true);
            if (!in_array($iconSingleColor['extension'], ['svg', 'png'])) {
                $this->setError('فرمت فایل باید svg یا png باشد');
                return true;
            }
        }

        if (!is_null($this->requestData['icon_multi_color'] ?? null)) {
            $iconMultiColor = json_decode($this->requestData['icon_multi_color'], true);
            if (!in_array($iconMultiColor['extension'], ['svg', 'png'])) {
                $this->setError('فرمت فایل باید svg یا png باشد');
                return true;
            }
        }

        return false;
    }
}
