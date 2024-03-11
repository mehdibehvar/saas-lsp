<?php

namespace App\Modules\Portfolio\Http\Requests\V3\Admin;

use App\Http\Requests\BaseRequest;

class PortfolioGalleryStoreRequest extends BaseRequest
{
    public function rules()
    {
        return [
            'file'       => 'required|string',
        ];
    }
}
