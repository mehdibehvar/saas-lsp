<?php

namespace App\Modules\CMS\Validators;

use App\Core\General\Contracts\EntityValidator;

class PostParamValidator extends EntityValidator
{
    private array $acceptedWith = [
        'terms',
        'categories',
        'mainCategories',
        'comments',
        'user',
    ];

    public function rules(): array
    {
        return [
            'with' => 'nullable|array',
        ];
    }

    public function hasCustomError(): bool
    {
        if(isset($this->requestData['with']) and empty(array_intersect($this->requestData['with'], $this->acceptedWith))){
            $this->setError('with انتخاب شده معتبر نمیباشد');

            return true;
        }

        return false;
    }
}
