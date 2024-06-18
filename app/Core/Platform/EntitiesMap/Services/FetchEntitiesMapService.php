<?php

namespace App\Core\Platform\EntitiesMap\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use ImanGhafoori\ComposerJson\ComposerJson;
use Symfony\Component\Finder\Finder;

class FetchEntitiesMapService
{
    public static function handle(array $includes = [], array $excludes = []): array
    {
        $autoloader = ComposerJson::make(base_path())->readAutoload();

        $entities = [];
        foreach ($autoloader as $path => $autoload) {
            foreach ($autoload as $namespace => $psr4Path) {
                $path = base_path($psr4Path);
                foreach (Finder::create()->files()->name('*.php')->in($path) as $file) {
                    $classNamespace = str_replace('/', '\\', $namespace.$file->getRelativePathname());
                    $classNamespace = str_replace('.php', '', $classNamespace);
                    if (str_contains($classNamespace, 'menu')) {
                        continue;
                    }
                    if (! class_exists($classNamespace)) {
                        continue;
                    }
                    if (! is_subclass_of($classNamespace, Model::class)) {
                        continue;
                    }
                    if (! empty($includes) && ! str($classNamespace)->contains($includes)) {
                        continue;
                    }
                    if (! empty($excludes) && str($classNamespace)->contains($excludes)) {
                        continue;
                    }

                    $parts      = explode('/', Str::replace("\\", '/', $file->getPath()));
                    $entities[] = [
                        'namespace'  => $classNamespace,
                        'table_name' => (new $classNamespace)->getTable(),
                        'module'     => $parts[count($parts) - 2],
                    ];
                }
            }
        }

        return $entities;
    }
}
