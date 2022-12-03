<?php

namespace Modules\CMS\Http\Requests\Web;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\CMS\Enums\PostType;

class StorePostRequest extends FormRequest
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
            'slug' => 'required|regex:/^[A-Za-z0-9.-]+$/|unique:posts,slug',
            // 'persona_ids' => 'required', // TODO add exists rule after marketing module
            'type' => ['required', Rule::in($validPostsTypes)],
            'deadline' => 'required|date|after_or_equal:today',
            'author_id' => 'required', // TODO add exists rule after user module
            'note' => 'required',
            // 'category', // TODO complete after make relation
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
