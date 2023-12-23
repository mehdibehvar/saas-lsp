<?php

namespace App\Core\User\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;

class UserTransformer extends BaseTransformer
{
    protected array $blackListFields = [
        'permissions',
        'code',
        'national_code',
        'funnel_status',
        'roles',
        'funnel_meta',
        'meta',
        'remember_token',
        'deleted_at',
    ];

}
