<?php

namespace App\Core\Comment\Http\Transformers;

use App\Transformers\BaseTransformer;

class CommentTransformer extends BaseTransformer
{
    protected array $blackListFields = [
        'entity_id',
        'entity_type',
        'deleted_at',
        'ip',
    ];
}
