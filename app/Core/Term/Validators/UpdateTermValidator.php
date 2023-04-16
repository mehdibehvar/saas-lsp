<?php

namespace App\Core\Term\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Core\Term\Enums\TermModule;
use App\Core\Term\Enums\TermType;
use Illuminate\Validation\Rule;

class UpdateTermValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'type' => 'required',
            'slug' => ['required', 'alpha_dash', Rule::unique('core_terms', 'slug')->where('type', $this->requestData['type'])->where('module', $this->requestData['module'])->ignore($this->requestData['id'])],
            'name_en' => 'required|min:2',
            'name_fa' => 'required|min:2',
            'related_keywords' => 'nullable',
            'content' => 'required',
            'media' => 'nullable',
            'meta' => 'nullable',
            'is_tech' => 'nullable',
            'parent_id' => ['nullable', Rule::exists('core_terms', 'id')->where('type', $this->requestData['type'])],
            'module' => 'required',
        ];
    }

    public function hasCustomError(): bool
    {
        if (!TermType::tryFrom($this->requestData['type']) instanceof TermType) {
            $this->setError('تایپ معتبر نیست!');

            return true;
        }

        if (!TermModule::tryFrom($this->requestData['module']) instanceof TermModule) {
            $this->setError('ماژول انتخابی معتبر نیست!');

            return true;
        }

        return false;
    }
}
