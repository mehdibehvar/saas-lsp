<?php

namespace App\Modules\Gamification\Badge\Http\Transformers\V3\Client;

use App\Core\User\Http\Transformers\V3\Client\SafeUserTransformer;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\Gamification\Badge\Entities\UserBadge;
use App\Modules\Gamification\Badge\Http\Transformers\V3\Client\BadgeTransformer;

class UserBadgeTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'badge',
		'user',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'user_id',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'user_id',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'user_id',
	];*/

    public function includeBadge(UserBadge $userBadge): Item
    {
        $badge = $userBadge->badge;

        return $this->item($badge, new BadgeTransformer($this->request), 'badge');
    }

    public function includeUser(UserBadge $userBadge): Item
    {
        $user = $userBadge->user;

        return $this->item($user, new SafeUserTransformer($this->request), 'user');
    }

}
