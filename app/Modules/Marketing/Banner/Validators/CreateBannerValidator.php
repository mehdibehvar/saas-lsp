<?php

namespace App\Modules\Marketing\Banner\Validators;

use App\Core\General\Contracts\EntityValidator;

class CreateBannerValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'title' => 'required|min:2',
            'slug' => 'required|unique:marketing_banners,slug',
            'image' => 'required',
            'url' => 'required|min:2|url',
            'width' => 'required',
            'height' => 'required',
            'is_active' => 'required',
            'starts_at' => 'date',
            'ends_at' => 'date',
            'unique_id' => 'string|size:32',
        ];
    }
}
