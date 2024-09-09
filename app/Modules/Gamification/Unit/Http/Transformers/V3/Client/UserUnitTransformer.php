<?php

namespace App\Modules\Gamification\Unit\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\Gamification\Unit\Entities\UserUnit;
use App\Modules\Gamification\Unit\Http\Transformers\V3\Client\UnitTransformer;
use App\Core\Platform\Event\Http\Transformers\V3\Client\EventTransformer;
use App\Core\User\Http\Transformers\V3\Client\SafeUserTransformer;

class UserUnitTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'unit',
		'event',
		'actor',
		'from',
		'to',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'type',
		'unit_id',
		'event_id',
		'count',
		'entity_type',
		'entity_id',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'type',
		'unit_id',
		'event_id',
		'count',
		'entity_type',
		'entity_id',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'type',
		'unit_id',
		'event_id',
		'count',
		'entity_type',
		'entity_id',
	];*/

    public function includeUnit(UserUnit $userUnit): Item
    {
        $unit = $userUnit->unit;

        return $this->item($unit, new UnitTransformer($this->request), 'unit');
    }

    public function includeEvent(UserUnit $userUnit): Item
    {
        $event = $userUnit->event;

        return $this->item($event, new EventTransformer($this->request), 'event');
    }

    public function includeActor(UserUnit $userUnit): Item
    {
        $actor = $userUnit->actor;

        return $this->item($actor, new SafeUserTransformer($this->request), 'actor');
    }

    public function includeFrom(UserUnit $userUnit): Item
    {
        $from = $userUnit->from;

        return $this->item($from, new SafeUserTransformer($this->request), 'from');
    }

    public function includeTo(UserUnit $userUnit): Item
    {
        $to = $userUnit->to;

        return $this->item($to, new SafeUserTransformer($this->request), 'to');
    }

}
