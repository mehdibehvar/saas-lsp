<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Services;

use Illuminate\Database\Eloquent\Model;

class ListenEloquentEvent
{
    public function __construct(
        private CollectCacheModel $collectCacheModel
    ) {
    }

    public function handle($eventName, $model): void
    {
        $eventName = str($eventName)->between('eloquent.', ':')->value();

        if (!$model instanceof Model) {
            return;
        }

        $modelClass = \get_class($model);

        $relatedEntities = $this->collectCacheModel->getModelListen($modelClass);

        $updatedModels = [];
        foreach ($relatedEntities as $relatedEntity) {
            foreach ($this->collectCacheModel->getCacheKey($relatedEntity) as $cacheKeyName => $cacheKeyItem) {
                if ($cacheKeyItem['relatedEntity'] === $modelClass) {
                    $handlerName = str($relatedEntity)
                        ->afterLast('Entities\\')
                        ->value()
                    ;
                    $handler = str($relatedEntity)
                        ->beforeLast('Entities')
                        ->append("Services\\CacheHandlers\\{$handlerName}CacheHandler")
                        ->value()
                    ;
                    $method = str($cacheKeyName)
                        ->camel()
                        ->value()
                    ;
                    if (!class_exists($handler) || !method_exists($handler, $method) || !method_exists($handler, 'relationId')) {
                        throw new \Exception("{$handler} doesnt exist.");
                    }
                    info($handler . ':' . $method);
                    $class = resolve($handler);
                    $value = $class->{$method}($model, $eventName);
                    settype($value, $cacheKeyItem['cast']);

                    $relatedEntityId                                                                = $class->relationId($model);
                    $updatedModels[implode(',', [$relatedEntity, $relatedEntityId])][$cacheKeyName] = $value;
                }
            }
        }

        foreach ($updatedModels as $model => $value) {
            list($class, $id) = explode(',', $model);
            $model            = (new $class())->find($id);
            $filedName        = $model->cacheFieldName;
            $value            = array_merge($model->{$filedName} ?? [], $value);
            $model->update([
                $filedName => $value,
            ]);
        }
    }
}
