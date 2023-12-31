<?php

namespace App\Modules\Gamification\Gift\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\Gamification\Gift\Entities\UserGift;
use App\Modules\Gamification\Gift\Http\Transformers\V3\Client\GiftTransformer;
use App\Modules\Gamification\Gift\Http\Transformers\V3\Client\GiftUnlockConditionTransformer;
use App\Core\User\Http\Transformers\V3\Client\UserTransformer;

class UserGiftTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'gift',
		'unlockCondition',
		'user',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'user_id',
		'gift_id',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'user_id',
		'gift_id',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'user_id',
		'gift_id',
	];*/

    public function includeGift(UserGift $userGift): Item
    {
        $gift = $userGift->gift;

        return $this->item($gift, new GiftTransformer($this->request), 'gift');
    }
    public function includeUnlockCondition(UserGift $userGift): Item
    {
        $unlockCondition = $userGift->unlockCondition;

        return $this->item($unlockCondition, new GiftUnlockConditionTransformer($this->request), 'unlockCondition');
    }
    public function includeUser(UserGift $userGift): Item
    {
        $user = $userGift->user;

        return $this->item($user, new UserTransformer($this->request), 'user');
    }

}
