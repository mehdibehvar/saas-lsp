<?php

namespace App\Modules\Gamification\Unit\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\Gamification\Unit\Entities\UnitAssignmentCondition;
use App\Modules\Gamification\Unit\Http\Transformers\V3\Client\UnitTransformer;
use App\Core\Platform\Event\Http\Transformers\V3\Client\EventTransformer;

class UnitAssignmentConditionTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'unit',
		'event',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'unit_id',
		'event_id',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'unit_id',
		'event_id',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'unit_id',
		'event_id',
	];*/

    public function includeUnit(UnitAssignmentCondition $unitAssignmentCondition): Item
    {
        $unit = $unitAssignmentCondition->unit;

        return $this->item($unit, new UnitTransformer($this->request), 'unit');
    }
    public function includeEvent(UnitAssignmentCondition $unitAssignmentCondition): Item
    {
        $event = $unitAssignmentCondition->event;

        return $this->item($event, new EventTransformer($this->request), 'event');
    }

}
