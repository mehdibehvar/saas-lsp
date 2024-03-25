<?php

namespace App\Core\User\Http\Transformers\V3\Client;

use App\Core\User\Entities\User;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Item;

class UserTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
        'resume',
    ];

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
        'password',
    ];

    protected array $additionalFields = [
        'full_name',
    ];

    public function includeResume(User $user): Item
    {
        $resume = $user->resume;

        return $this->item($resume, new ResumeTransformer($this->request), 'resume');
    }

    public function addFullName(User $user): ?string
    {
        return $user->full_name;
    }
}
