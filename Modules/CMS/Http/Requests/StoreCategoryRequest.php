<?php

namespace Modules\CMS\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\CMS\Entities\Term;
use Modules\CMS\Enums\TermType;

class StoreCategoryRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'slug' => ['required', 'alpha_dash', Rule::unique('terms')->where('type', TermType::Category->value)],
            'name_en' => ['required', 'min:2'],
            'name_fa' => ['required', 'min:2'],
            'related_keywords' => ['nullable'],
            'content' => ['required'],
            'media' => ['nullable'],
            'meta' => ['nullable'],
            'is_tech' => ['nullable'],
            'parent_id' => ['nullable', Rule::exists('terms', 'id')->where('type', TermType::Category->value)],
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
