<?php

namespace Core\Term\Validators;

use Core\Term\Enums\TermType;
use Illuminate\Validation\Rule;

class StoreTagValidator extends StoreCategoryValidator
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'slug' => ['required', 'alpha_dash', Rule::unique('terms')->where('type', TermType::Tag->value)],
            'parent_id' => ['nullable', Rule::exists('terms', 'id')->where('type', TermType::Tag->value)],
        ]);
    }
}
