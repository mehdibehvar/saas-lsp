<?php

namespace App\Modules\SalesFlow\Cart\Validators;

use App\Core\General\Contracts\EntityValidator;

class AddToCartValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'entity_type' => 'required|string',
            'entity_id' => 'required|numeric',
            'ip' => 'nullable|ip',
        ];
    }

    public function messages(): array
    {
        return [
            'entity_type' => 'آيتم مورد نظر یافت نشد.',
            'entity_id' => 'آيتم مورد نظر یافت نشد.',
        ];
    }

    public function attributes(): array
    {
        return ['ip' => 'آی پی'];
    }

    public function hasCustomError(): bool
    {
        $et = base64_decode($this->get('entity_type'));
        if (! method_exists($et, 'query')) {
            $this->setError('آيتم مورد نظر یافت نشد.');

            return true;
        }
        $entity = $et::query()->find($this->get('entity_id'));
        if (! $entity) {
            $this->setError('آيتم مورد نظر یافت نشد.');

            return true;
        }

        return false;
    }
}
