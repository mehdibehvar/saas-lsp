<?php

namespace App\Core\Term\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Core\Term\Enums\TermType;
use Illuminate\Validation\Rule;

class UpdateCategoryValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'slug' => ['required', 'alpha_dash', Rule::unique('core_terms')->where('type', TermType::Category->value)->ignore($this->requestData['id'])],
            'name_en' => 'required|min:2',
            'name_fa' => 'required|min:2',
            'related_keywords' => 'nullable',
            'content' => 'required',
            'media' => 'nullable',
            'meta' => 'nullable',
            'is_tech' => 'nullable',
            'parent_id' => ['nullable', Rule::exists('core_terms', 'id')->where('type', TermType::Category->value)],
        ];
    }
}
