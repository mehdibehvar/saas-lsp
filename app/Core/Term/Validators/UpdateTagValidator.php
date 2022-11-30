<?php

namespace Core\Term\Validators;

use Core\Term\Enums\TermType;
use Illuminate\Validation\Rule;

class UpdateTagValidator extends StoreTagValidator
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'slug' => ['required', 'alpha_dash', Rule::unique('terms')->where('type', TermType::Tag->value)->ignore($this->requestData['id'])],
        ]);
    }
}
