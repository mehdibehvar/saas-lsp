<?php

namespace App\Core\Comment\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;

class CommentTransformer extends BaseTransformer
{
    protected array $blackListFields = [
        'entity_id',
        'entity_type',
        'deleted_at',
        'ip',
    ];

    protected array $hiddenFieldsInTransformMany = [];
}
