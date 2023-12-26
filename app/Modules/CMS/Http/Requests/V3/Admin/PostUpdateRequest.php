<?php

namespace App\Modules\CMS\Http\Requests\V3\Admin;

use App\Http\Requests\BaseRequest;

class PostUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [
            'slug' => 'required',
            'wp_slug' => 'required',
            'content' => 'required',
            'type' => 'required',
            'creator_id' => 'required',
            'author_id' => 'required',
            'title' => 'required',
            'status' => 'required',
        ];
    }
}
