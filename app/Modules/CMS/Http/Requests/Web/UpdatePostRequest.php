<?php

namespace Modules\CMS\Http\Requests\Web;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;
use Modules\CMS\Enums\PostType;

class UpdatePostRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $validPostsTypes = collect(PostType::cases())->pluck('value')->toArray();
        return [
            'title' => 'required|min:2',
            'slug' => ['required', 'regex:/^[A-Za-z0-9.-]+$/', Rule::unique('posts', 'slug')->ignore($this->post)],
            'type' => ['required', Rule::in($validPostsTypes)],
            'content' => 'required',
            'thumbnail' => 'nullable|mimes:jpg,jpeg,png|max:20000', // max 20mb filesize
            'media' => 'nullable|mimes:mp3,mp4|max:200000', // max 200mb filesize
            'media_name' => 'required_with:media',
            // 'category', // TODO complete after make relation
            // TODO meta data
            // TODO seo keys should be complete
            // TODO properties should be complete
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }
}
