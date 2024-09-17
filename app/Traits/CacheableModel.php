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

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

trait CacheableModel
{
    public string $cacheFieldName = 'cache';

    public function initializeCacheableModel(): void
    {
        $this->mergeFillable([$this->cacheFieldName]);
        $this->mergeCasts([
            $this->cacheFieldName => 'array',
        ]);
    }

    public static function bootCacheableModel(): void
    {
        static::saving(static function (Model $model): void {
            $model->validateCacheField();
        });

        static::addGlobalScope('noCacheQuery', function (Builder $builder): void {
            $builder->macro('where', function ($builder, $column, $operator = null, $value = null, $boolean = 'and') {
                if ('cache' === $column) {
                    throw new \InvalidArgumentException("Querying on `{$this->cacheFieldName}` field is not allowed.");
                }

                return $builder->where($column, $operator, $value, $boolean);
            });
        });
    }

    public function setCacheAttribute($value): void
    {
        $this->validateCacheData($value);
        $this->attributes['cache'] = json_encode($value);
    }

    protected function validateCacheField(): void
    {
        if (!\array_key_exists($this->cacheFieldName, $this->getAttributes())) {
            throw new \InvalidArgumentException("Model must have a `{$this->cacheFieldName}` field.");
        }
    }

    protected function validateCacheData(array &$data): void
    {
        // TODO if delete any key this section throw exception
        foreach ($data as $key => $val) {
            if (!isset(self::$cacheKey[$key])) {
                throw new \InvalidArgumentException("Invalid key in cache: {$key}");
            }

            $expectedType = self::$cacheKey[$key]['cast'];
            $validators   = [
                'int'     => 'is_int',
                'integer' => 'is_int',
                'bool'    => 'is_bool',
                'boolean' => 'is_bool',
                'float'   => 'is_float',
                'double'  => 'is_float',
                'string'  => 'is_string',
                'array'   => 'is_array',
                'object'  => 'is_object',
                'null'    => 'is_null',
            ];
            if (isset($validators[$expectedType])) {
                $validatorFunction = $validators[$expectedType];

                if (!$validatorFunction($val)) {
                    $actualType = \gettype($val);

                    throw new \InvalidArgumentException("Invalid type for key {$key}. Expected {$expectedType}. Actual is {$actualType}");
                }
            } else {
                throw new \InvalidArgumentException("Invalid expected type {$expectedType} for key {$key}.");
            }
        }
    }
}
