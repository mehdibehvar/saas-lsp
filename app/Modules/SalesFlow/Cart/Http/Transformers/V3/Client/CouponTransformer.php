<?php

namespace App\Modules\SalesFlow\Cart\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;

class CouponTransformer extends BaseTransformer
{
    protected array $availableIncludes = [];

    protected array $blackListFields = [
        'creator_id',
        'owner_type',
        'owner_id',
        'apply_separately_to_all',
        'limit_per_user',
        'is_grouped',
        'must_have_entities',
        'deleted_at',
    ];
}
