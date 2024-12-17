<?php

namespace App\Modules\CMS\Http\Requests\V3\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSeriesOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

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
            'order' => 'required|integer',
        ];
    }
}
