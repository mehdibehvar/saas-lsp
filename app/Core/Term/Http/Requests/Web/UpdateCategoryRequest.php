<?php

namespace Core\Term\Http\Requests\Web;


use Core\Term\Enums\TermType;
use Illuminate\Validation\Rule;

class UpdateCategoryRequest extends StoreCategoryRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return array_merge(parent::rules(), [
            'slug' => ['required', 'alpha_dash', Rule::unique('terms')->where('type', TermType::Category->value)->ignore($this->category)],
        ]);
    }
}
