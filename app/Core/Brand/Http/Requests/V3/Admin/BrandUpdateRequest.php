<?php

namespace App\Core\Brand\Http\Requests\V3\Admin;

use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

class BrandUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [
            'name_fa' => 'required|string|min:3',
            'name_en' => 'required|string|min:3',
            'slug'    => [
                'required',
                'string',
                'min:3',
                Rule::unique('core_brands', 'slug')->ignore($this->id),
            ],
            'order'       => 'required|int',
            'description' => 'nullable|string|min:10',
            'logo'        => 'nullable',
        ];
    }
}
