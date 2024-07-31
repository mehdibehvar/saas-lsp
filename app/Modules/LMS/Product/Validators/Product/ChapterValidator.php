<?php

namespace App\Modules\LMS\Product\Validators\Product;

use App\Core\General\Contracts\EntityValidator;

class ChapterValidator extends EntityValidator
{
    private array $acceptedRelations = [
        'product',
        'attachments',
        'media',
        'publishedChildren',
        'publishedChildren.attachments',
        'parent',
        'topics',
        'reviews',
        'children',
    ];

    public function rules(): array
    {
        return [
            'with' => 'nullable|string'
        ];
    }

    public function hasCustomError(): bool
    {
        $with = $this->getWith();

        foreach ($with as $item){
            if(!in_array($item, $this->acceptedRelations)){
                $this->setError('with معتبر نیست');

                return true;
            }
        }

        return false;
    }

    public function getWith(): array
    {
        return json_decode($this->requestData['with'] ?? '', true) ?? [];
    }
}
