<?php

namespace App\Core\Brand\Http\Requests\V3\Admin;

use App\Http\Requests\BaseRequest;

class BrandStoreRequest extends BaseRequest
{
    public function rules()
    {
        return [
            'name_fa'     => 'required|string|min:3',
            'name_en'     => 'required|string|min:3',
            'slug'        => 'required|string|min:3|unique:core_brands,slug',
            'order'       => 'required|int',
            'logo'        => 'required',
            'description' => 'nullable|string|min:10',
        ];
    }
}
