<?php

namespace App\Core\ShortLink\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\ShortLink\Services\LinkShortener\LinkShortener;
use App\Core\User\Contracts\Policy;
use App\Core\User\Entities\User;
use App\Models\BaseModel;

class ShortLinkPolicy extends Policy
{
    const shortenerDisabled = 'کوتاه کننده لینک فعال نمی باشد.';

    protected string $module = 'shortlink';

    public function view(User $user, BaseModel $entity): AccessResponse
    {
        if (!LinkShortener::isActive()) {
            return AccessResponse::deny(self::shortenerDisabled);
        }

        return parent::view($user, $entity);
    }

    public function create(User $user): AccessResponse
    {
        if (!LinkShortener::isActive()) {
            return AccessResponse::deny(self::shortenerDisabled);
        }

        return parent::create($user);
    }

    public function update(User $user, BaseModel $entity): AccessResponse
    {
        if (!LinkShortener::isActive()) {
            return AccessResponse::deny(self::shortenerDisabled);
        }

        return parent::update($user, $entity);
    }

    public function delete(User $user, BaseModel $entity): AccessResponse
    {
        if (!LinkShortener::isActive()) {
            return AccessResponse::deny(self::shortenerDisabled);
        }

        return parent::delete($user, $entity);
    }
}
