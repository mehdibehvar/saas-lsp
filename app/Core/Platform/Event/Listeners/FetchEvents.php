<?php

namespace App\Core\Platform\Event\Listeners;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\Platform\Event\Entities\Event;
use App\Services\EventsMapService;
use Exception;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use ReflectionClass;
use ReflectionException;

class FetchEvents
{
    public function __construct(
    ) {
    }

    public function handle()
    {
        Cache::forget('business-events');
        EventsMapService::getInstance()->reset();

        $events = EventsMapService::getInstance()->getEvents();
        Event::query()
            ->whereNotIn('event', $events)
            ->delete()
        ;
        foreach ($events as $event) {
            $explode = explode('\\', $event);
            $name = class_basename($event);
            Event::query()
                ->updateOrCreate(
                    [
                        'interface' => BusinessEvent::class,
                        'event' => $event,
                    ],
                    [
                        'module' => isset($explode[2]) ? Str::lower($explode[2]) : '',
                        'name_en' => Str::snake($name, ' '),
                        'name_fa' => $event::toPersian(),
                        'payload' => $this->getProperties($event),
                    ]
                );
        }
    }

    protected function getProperties($event): array
    {
        $properties = [];
        $columns = [];
        try {
            $reflection = (new ReflectionClass($event))->getConstructor()->getParameters();
        } catch (Exception | ReflectionException $e) {
            return [];
        }

        foreach ($reflection as $param) {
            $type = $param->getType();
            if (! class_exists($type->getName())
               || ! is_subclass_of($type->getName(), Model::class)) {
                continue;
            }
            $obj = resolve($type->getName());
            $properties[$obj->getTable()] = $param->name;
            $databaseDriver = config('database.default');
            $databaseName = config("database.connections.$databaseDriver.database");
            $DBColumns = collect(
                DB::select(
                    "SELECT COLUMN_NAME, COLUMN_COMMENT FROM INFORMATION_SCHEMA.COLUMNS
                              WHERE TABLE_SCHEMA = '$databaseName'
                                AND TABLE_NAME = '{$obj->getTable()}'
                                AND (DATA_TYPE = 'bigint' OR DATA_TYPE = 'int')"
                )
            )->pluck('COLUMN_COMMENT', 'COLUMN_NAME');
            $DBColumns = $this->ignoreUselessColumns($DBColumns);

            foreach ($DBColumns as $column => $comment) {
                $columnWithTable = $obj->getTable().'.'.$column;
                if (str_contains($columnWithTable, '.id') && $columnWithTable != 'users.id') {
                    continue;
                }
                $columns[$columnWithTable] = $comment;
            }
        }

        return ['properties' => $properties, 'columns' => $columns];
    }

    protected function ignoreUselessColumns($DBColumns): array
    {
        $uselessColumns = [
            'bpm_task_id', 'current_workflow_state', 'workflow_id',
            'workflow_state_id ', 'workflow_final_status', 'priority',
            'value', 'size', 'duration', 'type', 'status', 'seconds_to_done',
            'count', 'unit_id', 'badge_id', 'unlock_condition_id', 'resource_id',
            'likes', 'views', 'tokenable_id', 'topic_id', 'provider_id', 'entity_id',
            'income', 'timeout', 'parent_id', 'order_in_group', 'organization_id',
            'must_paid', 'current_paid', 'cart_id', 'access_percent', 'visited_count',
            'destination_id', 'chapter_id', 'category_id', 'product_id', 'company_id',
            'price_value', 'gift_id', 'event_id', 'user_id_column', 'price', 'state_id',
            'wallet_balance', 'payment_sum', 'payment_avg', 'reply_count', 'max_duration',
            'domain_id', 'views', 'clicks', 'term_id', 'second', 'event_id', 'payment_id',
            'order', 'vote_sum', 'estimated_time', 'demo_items', 'order', 'followup_count',
            'item_id', 'is_installment', 'main_items_count', 'completed_count', 'started_count',
            'main_price', 'campaign_id', 'payment_plan_id', 'payment_type', 'gifted_because_of',
        ];
        $columns = [];
        foreach ($DBColumns as $column => $comment) {
            if (in_array($column, $uselessColumns)) {
                continue;
            }
            $columns[$column] = $comment;
        }

        return $columns;
    }
}
