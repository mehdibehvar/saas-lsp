<?php

namespace App\Modules\Marketing\PageEditor\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Entities\User;
use App\Modules\Marketing\PageEditor\Entities\PageMeta;

// TODO: develop PageMetaPolicies.
class PageMetaPolicies
{
    public function getMetadata(User $user): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function updateForm(User $user): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function create(User $user): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function update(User $user, PageMeta $pageMeta): AccessResponse
    {
        return AccessResponse::allow();
    }
}
