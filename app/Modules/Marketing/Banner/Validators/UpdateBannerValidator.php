<?php

namespace App\Modules\Marketing\Banner\Validators;

use App\Core\General\Contracts\EntityValidator;
use Illuminate\Validation\Rule;

class UpdateBannerValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'title' => 'required|min:2',
            'slug' => ['required', 'regex:/^[A-Za-z0-9.-]+$/', Rule::unique('marketing_banners', 'slug')->ignore($this->requestData['id'])],
            'image' => 'nullable',
            'url' => 'required|min:2|url',
            'width' => 'required',
            'height' => 'required',
            'is_active' => 'required',
            'starts_at' => 'date',
            'ends_at' => 'date',
        ];
    }
}
