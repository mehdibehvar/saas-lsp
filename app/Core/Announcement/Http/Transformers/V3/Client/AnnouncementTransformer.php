<?php

namespace App\Core\Announcement\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\Announcement\Entities\Announcement;
use App\Core\Announcement\Http\Transformers\V3\Client\AnnouncementTransformer;
use App\Core\Platform\Event\Http\Transformers\V3\Client\EventTransformer;

class AnnouncementTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'entity',
		'event',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'title',
		'content',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'title',
		'content',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'title',
		'content',
	];*/

    public function includeEntity(Announcement $announcement): Item
    {
        $entity = $announcement->entity;

        return $this->item($entity, new AnnouncementTransformer($this->request), 'entity');
    }
    public function includeEvent(Announcement $announcement): Item
    {
        $event = $announcement->event;

        return $this->item($event, new EventTransformer($this->request), 'event');
    }

}
