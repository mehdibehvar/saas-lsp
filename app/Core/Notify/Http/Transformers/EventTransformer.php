<?php

namespace App\Core\Notify\Http\Transformers;
use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\Platform\Event\Utilities\BusinessEventUtil;
use App\Transformers\BaseTransformer;

class EventTransformer extends BaseTransformer
{
    protected array $additionalFields = [
        'events',
        'columns',
        'conditions',
        'customVariableKeys',
    ];

    public function transform($event): array
    {
        return [
            'event' => $event,
            'events' => BusinessEventUtil::getEvents(BusinessEvent::class),
            'columns' => $event->payload['columns'] ?? [],
            'conditions' => BusinessEventUtil::getConditions($event),
            'customVariableKeys' =>  BusinessEventUtil::getCustomVariableKeys($event),
        ];
    }
}
