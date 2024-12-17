<?php

namespace App\Modules\CMS\Http\Requests\V3\Admin;

use Illuminate\Foundation\Http\FormRequest;

class AddPostToSeriesRequest extends FormRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'post_id' => 'required|exists:cms_posts,id',
            'series_id' => 'required|exists:cms_series,id',
        ];
    }
}
