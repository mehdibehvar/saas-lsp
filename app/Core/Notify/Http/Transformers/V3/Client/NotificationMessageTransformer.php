<?php

namespace App\Core\Notify\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\Notify\Entities\NotificationMessage;
use App\Core\Notify\Http\Transformers\V3\Client\NotificationMessageTransformer;
use App\Core\Platform\Event\Http\Transformers\V3\Client\EventTransformer;

class NotificationMessageTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'entity',
		'event',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'event_id',
		'title',
		'user_id_column',
		'is_active',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'event_id',
		'title',
		'user_id_column',
		'is_active',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'event_id',
		'title',
		'user_id_column',
		'is_active',
	];*/

    public function includeEntity(NotificationMessage $notificationMessage): Item
    {
        $entity = $notificationMessage->entity;

        return $this->item($entity, new NotificationMessageTransformer($this->request), 'entity');
    }
    public function includeEvent(NotificationMessage $notificationMessage): Item
    {
        $event = $notificationMessage->event;

        return $this->item($event, new EventTransformer($this->request), 'event');
    }

}
