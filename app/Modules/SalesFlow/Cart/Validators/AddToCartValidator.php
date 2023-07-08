<?php

namespace App\Modules\SalesFlow\Cart\Validators;

use App\Core\General\Contracts\EntityValidator;
use Illuminate\Support\Facades\DB;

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
        $et = $this->get('entity_type');
        $entity = DB::table($et)->find($this->get('entity_id'));
        if (! $entity) {
            $this->setError('آيتم مورد نظر یافت نشد.');

            return true;
        }

        return false;
    }
}
