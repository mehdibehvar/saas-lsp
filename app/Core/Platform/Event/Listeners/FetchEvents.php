<?php

namespace App\Core\Platform\Event\Listeners;

use Illuminate\Database\Eloquent\Model;
use App\Core\Platform\Event\Entities\Event;
use App\Core\General\Contracts\Events\BusinessEvent;
use Exception;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use ImanGhafoori\ComposerJson\ComposerJson;
use ReflectionClass;
use ReflectionException;
use Symfony\Component\Finder\Finder;

class FetchEvents
{
    use Dispatchable;

    protected array $interfaces = [BusinessEvent::class];

    public function handle()
    {
        Cache::forget('business-events');
        $autoloader = ComposerJson::make(base_path())->readAutoload();

        foreach ($this->interfaces as $interface) {
            $events = $this->getEvents($autoloader, $interface);
            foreach ($events as $event) {
                $explode = explode('\\', $event);
                $name = class_basename($event);
                Event::query()
                    ->updateOrCreate([
                                         'interface' => $interface,
                                         'event' => $event,
                                     ], [
                                         'module' => str_contains('App\Core', $event) ? 'core' : Str::lower($explode[2]),
                                         'name_en' => Str::snake($name, ' '),
                                         'name_fa' => $event::toPersian(),
                                         'payload' => $this->getProperties($event),
                                     ]);
            }
        }
    }

    protected function getEvents(array $autoloads, $interface): array
    {
        $events = [];
        foreach ($autoloads as $path => $autoload) {
            foreach ($autoload as $namespace => $psr4Path) {
                $path = base_path($psr4Path);
                foreach (Finder::create()->files()->name('*.php')->in($path) as $file) {
                    $classNamespace = str_replace('/', '\\', $namespace.$file->getRelativePathname());
                    $classNamespace = str_replace('.php', '', $classNamespace);
                    if (str_contains($classNamespace, 'menu')) {
                        continue;
                    }
                    if (class_exists($classNamespace) && $this->checkClassImplementInterface($classNamespace, $interface)) {
                        $events[] = $classNamespace;
                    }
                }
            }
        }

        return $events;
    }

    protected function checkClassImplementInterface(string $class, string $interface): bool
    {
        try {
            $reflection = (new ReflectionClass($class));

            return $reflection->implementsInterface($interface) && ! $reflection->isAbstract();
        } catch (Exception | ReflectionException $e) {
            return false;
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
            if (! class_exists($type->getName()
               && ! is_subclass_of($type->getName(), \UnitEnum::class))) {
                continue;
            }
            $obj = resolve($type->getName());
            if ($obj instanceof Model) {
                $properties[$obj->getTable()] = $param->name;
                $databaseDriver = config('database.default');
                $databaseName = config("database.connections.$databaseDriver.database");
                $DBColumns = collect(
                    DB::select("SELECT COLUMN_NAME, COLUMN_COMMENT FROM INFORMATION_SCHEMA.COLUMNS
                                                  WHERE TABLE_SCHEMA = '$databaseName' AND TABLE_NAME = '{$obj->getTable()}'
                                                    and (DATA_TYPE = 'bigint' OR DATA_TYPE = 'int')")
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
