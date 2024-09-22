<?php

namespace App\Services\Cache;

use Illuminate\Database\Eloquent\Model;

class CacheHandlerBuilder
{
    private static $handler;
    private static $method;
    private mixed $value;

    public static function makeHandler(string $relatedEntity, string $cacheKeyName): self
    {
        $handlerName = str($relatedEntity)
            ->afterLast('Entities\\')
            ->value();


        self::$handler = resolve(
            str($relatedEntity)
                ->beforeLast('Entities')
                ->append("Services\\CacheHandlers\\{$handlerName}CacheHandler")
                ->value()
        );

        self::$method = str($cacheKeyName)
            ->camel()
            ->value();

        return new self();
    }

    public function call(int $entityId, string $eventName): self
    {
        $this->value = self::$handler->{self::$method}($entityId, $eventName);

        return $this;
    }

    public function cast(string $cast): self
    {
        settype($this->value, $cast);

        return $this;
    }

    public function getRelationId(Model $model): int
    {
        return self::$handler->relationId($model);
    }

    public function getValue(): mixed
    {
        return $this->value;
    }
}