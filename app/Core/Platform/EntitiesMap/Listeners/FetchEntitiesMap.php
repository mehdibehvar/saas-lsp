<?php

namespace App\Core\Platform\EntitiesMap\Listeners;

use App\Core\Platform\Entities\Platform;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use App\Core\General\Contracts\Events\BusinessEvent;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Cache;
use ImanGhafoori\ComposerJson\ComposerJson;
use Symfony\Component\Finder\Finder;

class FetchEntitiesMap
{
    use Dispatchable;

    protected array $interfaces = [BusinessEvent::class];

    public function handle()
    {
        Cache::forget('morph-map-relations');
        $autoloader = ComposerJson::make(base_path())->readAutoload();
        $dataEntities = Platform::query()
            ->where('type', '=', 'entity')
            ->select(['namespace', 'name_fa'])
            ->pluck( 'name_fa', 'namespace')
            ->toArray();

        $entities = [];
        foreach ($autoloader as $path => $autoload) {
            foreach ($autoload as $namespace => $psr4Path) {
                $path = base_path($psr4Path);
                foreach (Finder::create()->files()->name('*.php')->in($path) as $file) {
                    $classNamespace = str_replace('/', '\\', $namespace . $file->getRelativePathname());
                    $classNamespace = str_replace('.php', '', $classNamespace);
                    if (str_contains($classNamespace, 'menu')) {
                        continue;
                    }
                    if (class_exists($classNamespace) && is_subclass_of($classNamespace, Model::class)) {
                        $entities[] = [
                            'namespace' => $classNamespace,
                            'table_name' => (new $classNamespace)->getTable(),
                            'payload' => json_encode(['toPersian' => $dataEntities[$classNamespace] ?? ''], JSON_UNESCAPED_UNICODE)
                        ];
                    }
                }
            }
        }

        EntitiesMap::query()->delete();
        EntitiesMap::query()->insert($entities);
    }
}
