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
            ->value()
        ;

        $handler = resolve(str($relatedEntity)
            ->beforeLast('Entities')
            ->append("Services\\CacheHandlers\\{$handlerName}CacheHandler")
            ->value());

        if (! $handler instanceof CacheHandler) {
            throw new \Exception('Handler must implements `App\Services\Cache\CacheHandler` interface.');
        }

        self::$handler = $handler;

        self::$method = str($cacheKeyName)
            ->camel()
            ->value()
        ;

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

    public function getRelationId(Model $model): ?int
    {
        return self::$handler->relationId($model);
    }

    public function getValue(): mixed
    {
        return $this->value;
    }
}
