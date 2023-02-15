<?php

namespace App\Core\Event\Listeners;

use App\Modules\Gamification\Contract\GamificationEvent;
use App\Core\Event\Entities\Event;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use ImanGhafoori\ComposerJson\ComposerJson;
use ReflectionClass;
use Symfony\Component\Finder\Finder;

class FetchEvents
{
    use Dispatchable;

    public function handle()
    {
        Cache::forget('gamification-events');
        $autoloads = ComposerJson::make(base_path())->readAutoload();
        $interface = GamificationEvent::class;
        $events = $this->getEvents($autoloads, $interface);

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

    protected function getEvents(array $autoloads, $interface): array
    {
        $events = [];
        foreach ($autoloads as $path => $autoload) {
            foreach ($autoload as $namespace => $psr4Path) {
                $path = base_path($psr4Path);
                foreach (Finder::create()->files()->name('*.php')->in($path) as $file) {
                    $classNamespace = str_replace('/', '\\', $namespace.$file->getRelativePathname());
                    $classNamespace = str_replace('.php', '', $classNamespace);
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
        return (new ReflectionClass($class))->implementsInterface($interface);
    }

    protected function getProperties($event): array
    {
        $properties = [];
        $columns = [];
        $reflection = (new ReflectionClass($event))->getConstructor()->getParameters();
        foreach ($reflection as $param) {
            $type = $param->getType();
            if (! class_exists($type->getName())) {
                continue;
            }
            $obj = resolve($type->getName());
            if ($obj instanceof Model) {
                $properties[$obj->getTable()] = $param->name;
                $DBColumns = DB::getSchemaBuilder()->getColumnListing($obj->getTable());

                foreach ($DBColumns as $column) {
                    $columns[] = $obj->getTable().'.'.$column;
                }
            }
        }

        return ['properties' => $properties, 'columns' => $columns];
    }
}
