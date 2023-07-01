<?php

namespace App\Core\Quiz\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Core\General\Services\EntityMap\Facades\EntityMap;
use App\Core\Quiz\Enums\QuizType;

class QuizManagerValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'et' => 'required|string',
            'ei' => 'nullable|numeric',
            'is_wrapper' => 'nullable|in:0,1',
            'type' => 'nullable|in:' . implode(',', array_column(QuizType::cases(), 'value')),
        ];
    }

    public function hasCustomError(): bool
    {
        $entityType = $this->get('et');
        $entityId = $this->get('ei');

        if (!EntityMap::exists($entityType)) {
            $this->setError('مقادیر صحیح نمی باشند.');

            return true;
        }

        if ($entityId && !EntityMap::getEntity($entityType, $entityId)) {
            $this->setError('مقادیر صحیح نمی باشند.');

            return true;
        }

        return false;
    }

    public function attributes(): array
    {
        return  [
            'et' => 'پارامتر نوع',
            'ei' => 'پارامتر id',
        ];
    }
}
