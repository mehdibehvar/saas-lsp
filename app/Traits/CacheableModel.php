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

namespace App\Traits;

use App\Jobs\HandleModelCacheKeyJob;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

trait CacheableModel
{
    public string $cacheFieldName = 'cache';

    public function __call($name, $arguments)
    {
        if (preg_match('/^(get)(.+)Attribute$/', $name, $matches)) {
            $key = str($matches[2])->snake()->value();

            return $this->getAttribute($key);
        }

        return parent::__call($name, $arguments);
    }

    public function getAttribute($key)
    {
        $cacheKeyConfig = $this->getCacheKeyConfig($key);
        if (null !== $cacheKeyConfig) {
            $null = null;
            settype($null, $cacheKeyConfig['cast']);

            return $this->{$this->cacheFieldName}[$key] ?? $null;
        }

        return parent::getAttribute($key);
    }

    public function initializeCacheableModel(): void
    {
        $keys = $this->getCacheKeys();
        $this->append($keys);

        if (!empty($this->fillable)) {
            $this->mergeFillable([$this->cacheFieldName]);
        }
        $this->makeHidden($this->cacheFieldName);
        $this->mergeCasts([
            $this->cacheFieldName => 'array',
        ]);
    }

    public static function bootCacheableModel(): void
    {
        self::savingObserver();
        self::retrievedObserver();
        self::defineScope();
    }

    public static function savingObserver(): void
    {
        static::saving(static function (Model $model): void {
            if ($model->isDirty($model->cacheFieldName)) {
                $value = $model->{$model->cacheFieldName};
                $model->validateCacheData($value);
            }
        });
    }

    public static function retrievedObserver(): void
    {
        static::retrieved(static function (Model $model): void {
            if (!\array_key_exists($model->cacheFieldName, $model->getAttributes()) || !$model->id) {
                return;
            }
            $cacheKeys = $model->getCacheKeys();
            $cache = $model->{$model->cacheFieldName} ?? [];
            $keysInCache = array_keys($cache);
            if (empty(array_filter($cache))
                || array_diff($cacheKeys, $keysInCache)
                || array_diff($keysInCache, $cacheKeys)
            ) {
                HandleModelCacheKeyJob::dispatch($model);
            }
        });
    }

    public static function defineScope(): void
    {
        static::addGlobalScope('noCacheQuery', function (Builder $builder): void {
            $builder->macro('where', function ($builder, $column, $operator = null, $value = null, $boolean = 'and') {
                if ('cache' === $column) {
                    throw new \InvalidArgumentException("Querying on `{$this->cacheFieldName}` field is not allowed.");
                }

                return $builder->where($column, $operator, $value, $boolean);
            });
        });
    }

    public function clearCache(): void
    {
        self::query()->update([
            $this->cacheFieldName => null,
        ]);
    }

    protected function validateCacheField(): void
    {
        if (!\array_key_exists($this->cacheFieldName, $this->getAttributes())) {
            throw new \InvalidArgumentException("Model must have a `{$this->cacheFieldName}` field.");
        }
    }

    protected function validateCacheData(array $data): void
    {
        foreach ($data as $key => $val) {
            $this->validateCacheKey($key);
            $this->validateCacheValue($key, $val);
        }
    }

    private function validateCacheKey(string $key): void
    {
        if (null === $this->getCacheKeyConfig($key)) {
            throw new \InvalidArgumentException("Invalid key in cache: {$key}");
        }
    }

    private function validateCacheValue(string $key, $val): void
    {
        $expectedType      = $this->getCacheKeyConfig($key)['cast'];
        $validatorFunction = $this->getValidatorFunction($expectedType);

        if ('float' === $expectedType && 0 === $val) {
            return;
        }

        if (!$validatorFunction($val)) {
            $actualType = \gettype($val);

            throw new \InvalidArgumentException("Invalid type for key {$key}. Expected {$expectedType}. Actual is {$actualType}");
        }
    }

    private function getValidatorFunction(string $expectedType): callable
    {
        $validators = [
            'int'     => 'is_int',
            'integer' => 'is_int',
            'bool'    => 'is_bool',
            'boolean' => 'is_bool',
            'float'   => 'is_float',
            'double'  => 'is_float',
            'string'  => 'is_string',
            'array'   => 'is_array',
            'object'  => 'is_array',
            'null'    => 'is_null',
        ];

        if (!isset($validators[$expectedType])) {
            throw new \InvalidArgumentException("Invalid expected type {$expectedType}.");
        }

        return $validators[$expectedType];
    }

    private function getCacheKeyConfig(string $key): ?array
    {
        foreach (static::$cacheKey as $config) {
            if ($config['key'] === $key) {
                return $config;
            }
        }

        return null;
    }

    private function getCacheKeys(): array
    {
        return array_map(static fn ($item) => $item['key'], static::$cacheKey);
    }
}
