<?php

namespace App\Services;

use App\Models\BaseModel;
use App\Models\Contracts\BaseModelContract;
use ImanGhafoori\ComposerJson\ComposerJson;
use Qirolab\Laravel\Reactions\Models\Reaction;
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
                    $classNamespace = self::getNamespace($namespace, $file);
                    if (self::isInvalidModel($classNamespace, $includes, $excludes)) {
                        continue;
                    }
                    $entities[] = self::getInfoEntity($classNamespace);
                }
            }
        }

        return $entities;
    }

    private static function isInvalidModel(
        string $namespace,
        array  $includes = [],
        array  $excludes = []
    ): bool
    {
        return ! class_exists($namespace)
            || ! is_subclass_of($namespace, BaseModelContract::class)
            || in_array($namespace, self::ignoreList())
            || (! empty($includes) && ! str($namespace)->contains($includes))
            || (! empty($excludes) && str($namespace)->contains($excludes))
        ;
    }

    private static function ignoreList(): array
    {
        return [
            BaseModel::class,
            Reaction::class
        ];
    }

    private static function getNamespace(string $baseNamespace, mixed $file): string
    {
        $namespace = str_replace(
            '/',
            '\\',
            $baseNamespace.$file->getRelativePathname()
        );

        return str_replace('.php', '', $namespace);
    }

    public static function getInfoEntity(string $classNamespace): array
    {
        $parts      = explode('\\', $classNamespace);

        return [
            'namespace' => $classNamespace,
            'table_name' => (new $classNamespace)->getTable(),
            'module' => $parts[2] ?? null,
        ];
    }
}
