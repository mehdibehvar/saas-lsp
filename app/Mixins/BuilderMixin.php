<?php

namespace App\Mixins;

class BuilderMixin
{
    // issue: https://github.com/laravel/framework/pull/39210
    // solution: https://github.com/Sy-Dante/laravel-eloquent-with-not-overwritten
    public function withNotOverwritten()
    {
        return function ($relations, $callback = null) {
            // @var Builder $this
            if ($callback instanceof \Closure) {
                $prepareEagerLoads = $this->parseWithRelations(
                    [
                        $relations => $callback,
                    ]
                );
            } else {
                $prepareEagerLoads = $this->parseWithRelations(
                    \is_string($relations) ? \func_get_args() : $relations
                );
            }

            $eagerLoads = $this->getEagerLoads();

            // Not Overwritten eagerLoad
            foreach ($prepareEagerLoads as $name => $constraints) {
                // Already exists relationships?
                if (isset($eagerLoads[$name])) {
                    // Ignore
                    unset($prepareEagerLoads[$name]);
                }
            }

            return $this->setEagerLoads(array_merge($eagerLoads, $prepareEagerLoads));
        };
    }
}
