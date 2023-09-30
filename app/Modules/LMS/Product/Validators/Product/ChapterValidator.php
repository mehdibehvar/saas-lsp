<?php

namespace App\Modules\LMS\Product\Validators\Product;

use App\Core\General\Contracts\EntityValidator;

class ChapterValidator extends EntityValidator
{
    private array $acceptedRelations = [
        'product',
        'attachments',
        'publishedChildren',
        'publishedChildren.attachments',
        'parent',
        'topics',
        'reviews',
        'children',
    ];

    public function rules(): array
    {
        $with = implode(',', $this->acceptedRelations);
        return [
            'with' => "nullable|in:$with"
        ];
    }

    public function getWith(): array
    {
        return json_decode($this->requestData['with'] ?? '', true) ?? [];
    }
}
