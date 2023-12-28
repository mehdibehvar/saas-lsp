<?php

namespace App\Core\AutoAction\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\AutoAction\Entities\AutoAction;
use App\Core\User\Http\Transformers\V3\Client\UserTransformer;
use App\Core\AutoAction\Http\Transformers\V3\Client\AutoActionTransformer;
use App\Core\Platform\Event\Http\Transformers\V3\Client\EventTransformer;

class AutoActionTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'creator',
		'entity',
		'event',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'created_by',
		'event_id',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'created_by',
		'event_id',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'created_by',
		'event_id',
	];*/

    public function includeCreator(AutoAction $autoAction): Item
    {
        $creator = $autoAction->creator;

        return $this->item($creator, new UserTransformer($this->request), 'creator');
    }
    public function includeEntity(AutoAction $autoAction): Item
    {
        $entity = $autoAction->entity;

        return $this->item($entity, new AutoActionTransformer($this->request), 'entity');
    }
    public function includeEvent(AutoAction $autoAction): Item
    {
        $event = $autoAction->event;

        return $this->item($event, new EventTransformer($this->request), 'event');
    }

}
