<?php

namespace App\Modules\Gamification\Gift\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\Gamification\Gift\Entities\GiftUnlockCondition;
use App\Modules\Gamification\Gift\Http\Transformers\V3\Client\GiftTransformer;
use App\Core\Platform\Event\Http\Transformers\V3\Client\EventTransformer;

class GiftUnlockConditionTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'gift',
		'event',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'gift_id',
		'event_id',
		'title',
		'user_id_column',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'gift_id',
		'event_id',
		'title',
		'user_id_column',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'gift_id',
		'event_id',
		'title',
		'user_id_column',
	];*/

    public function includeGift(GiftUnlockCondition $giftUnlockCondition): Item
    {
        $gift = $giftUnlockCondition->gift;

        return $this->item($gift, new GiftTransformer($this->request), 'gift');
    }
    public function includeEvent(GiftUnlockCondition $giftUnlockCondition): Item
    {
        $event = $giftUnlockCondition->event;

        return $this->item($event, new EventTransformer($this->request), 'event');
    }

}
