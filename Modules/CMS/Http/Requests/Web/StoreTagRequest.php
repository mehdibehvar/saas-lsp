<?php

namespace Modules\CMS\Http\Requests\Web;

use Illuminate\Validation\Rule;
use Modules\CMS\Enums\TermType;

class StoreTagRequest extends StoreCategoryRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return array_merge(parent::rules(), [
            'slug' => ['required', 'alpha_dash', Rule::unique('terms')->where('type', TermType::Tag->value)],
            'parent_id' => ['nullable', Rule::exists('terms', 'id')->where('type', TermType::Tag->value)],
        ]);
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
