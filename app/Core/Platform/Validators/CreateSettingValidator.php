<?php

namespace App\Core\Platform\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Core\Platform\Enums\SettingType;
use Illuminate\Validation\Rule;

class CreateSettingValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'module' => ['required', Rule::exists('core_platform', 'slug')],
            'sub_module' => ['nullable', Rule::exists('core_platform', 'slug')],
            'title' => 'nullable',
            'type' => 'required',
            'payload' => 'nullable',
            'key' => 'required',
            'value' => 'nullable',
            'options' => 'nullable',
            'description' => 'nullable',
            'hidden' => ['required', Rule::in(['0', '1'])],
        ];
    }

    public function hasCustomError(): bool
    {
        if (!SettingType::tryFrom($this->requestData['type']) instanceof SettingType) {
            $this->setError('تایپ معتبر نیست!');

            return true;
        }

        return false;
    }
}
