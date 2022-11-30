<?php

namespace Core\Term\Validators;

use Core\Term\Enums\TermType;
use Illuminate\Validation\Rule;

class UpdateCategoryValidator extends StoreCategoryValidator
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'slug' => ['required', 'alpha_dash', Rule::unique('terms')->where('type', TermType::Category->value)->ignore($this->requestData['id'])],
        ]);
    }
}
