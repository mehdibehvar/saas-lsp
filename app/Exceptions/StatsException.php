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

namespace App\Exceptions;

class StatsException extends TechnicalException
{
    public const KEYS_NOT_FOUND = 'Stats not found for requested keys: :keys';

    public const INVALID_MODULE = 'Module :module must implement StatsModuleInterface';

    public const DUPLICATE_STAT_KEY = 'Duplicate key found in stats: :key';

    public const INVALID_STAT_TYPE = 'The value type :type is not allowed for stats';

    public static function keysNotFound(array $keys): self
    {
        return new self(str_replace(':keys', implode(', ', $keys), self::KEYS_NOT_FOUND));
    }

    public static function invalidModule(string $moduleClass): self
    {
        return new self(str_replace(':module', $moduleClass, self::INVALID_MODULE));
    }

    public static function duplicateStatKey(string $key): self
    {
        return new self(str_replace(':key', $key, self::DUPLICATE_STAT_KEY));
    }

    public static function invalidStatType(string $type): self
    {
        return new self(str_replace(':type', $type, self::INVALID_STAT_TYPE));
    }

    protected function statusCode(): HttpStatusCodeEnum
    {
        return HttpStatusCodeEnum::HTTP_UNPROCESSABLE_ENTITY;
    }
}
