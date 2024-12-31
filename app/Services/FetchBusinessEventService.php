<?php

namespace App\Services;

use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\General\Contracts\Events\BusinessEvent;
use ImanGhafoori\ComposerJson\ComposerJson;
use Symfony\Component\Finder\Finder;

class FetchBusinessEventService
{
    public function handle(string $basePath): array
    {
        $autoloader = ComposerJson::make($basePath)->readAutoload();

        $events = [];
        foreach ($autoloader as $autoload) {
            foreach ($autoload as $baseNamespace => $psr4Path) {
                $path = $basePath . '/' . $psr4Path;
                foreach (Finder::create()->files()->name('*.php')->in($path) as $file) {
                    $namespace = $this->getNamespace($baseNamespace, $file);
                    if ($this->isValidEvent($namespace)) {
                        $events[] = $namespace;
                    }
                }
            }
        }

        return $events;
    }

    private function getNamespace(string $baseNamespace, mixed $file): string
    {
        $namespace = str_replace(
            '/',
            '\\',
            $baseNamespace.$file->getRelativePathname()
        );

        return str_replace('.php', '', $namespace);
    }

    private function isValidEvent(string $namespace): bool
    {
        if (str_contains($namespace, '\\Routes\\')
            || str_contains($namespace, '\\Config\\')) {
            return false;
        }

        return class_exists($namespace)
            && ! in_array($namespace, $this->ignoreList())
            && is_subclass_of($namespace, BusinessEvent::class)
            && ! (new \ReflectionClass($namespace))->isAbstract();
    }

    private function ignoreList(): array
    {
        return [
            BusinessEvent::class,
            BaseBusinessEvent::class,
        ];
    }
}
