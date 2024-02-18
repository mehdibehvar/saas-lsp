<?php

declare(strict_types=1);

namespace App\Modules\Portfolio\Http\Requests\V3\Admin;

use App\Http\Requests\BaseRequest;

class PortfolioUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [
            'status' => 'required|numeric',
            'name' => 'required|string|min:3',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'url' => 'required|url',
            'description' => 'required',
            'thumbnail' => 'nullable',
            'video' => 'nullable',
            'progress_percent' => 'required|numeric|min:0|max:100',
            'brand_id' => 'required|numeric|exists:core_brands,id',
            'main_category' => 'required|numeric',
            'categories' => 'required|array',
            'tags' => 'required|array',
            'attributes' => 'nullable|array'
        ];
    }
}
