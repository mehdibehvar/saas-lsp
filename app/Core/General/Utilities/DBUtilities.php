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

namespace App\Core\General\Utilities;

use App\Core\Platform\Entities\Platform;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use App\Core\User\Entities\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DBUtilities
{
    public static function isPlatformLoaded(): bool
    {
        if (Cache::get('is_platform_table_loaded', false)) {
            return true;
        }

        if (!self::isConnectionOk() || !self::checkTable((new Platform())->getTable())) {
            return false;
        }

        return Cache::rememberForever(
            'is_platform_table_loaded',
            static function () {
                return true;
            }
        );
    }

    public static function isConnectionOk(): bool
    {
        try {
            Schema::hasTable((new User())->getTable());
        } catch (QueryException $exception) {
            return false;
        }

        return true;
    }

    public static function isEntitiesMapped(): bool
    {
        if (Cache::get('is_entities_mapped', false)) {
            return true;
        }

        if (!self::isConnectionOk() || !self::checkTable((new EntitiesMap())->getTable())) {
            return false;
        }

        return Cache::rememberForever(
            'is_entities_mapped',
            static function () {
                return true;
            }
        );
    }

    private static function checkTable(string $tableName)
    {
        if (!Schema::hasTable($tableName) || 0 === DB::table($tableName)->count()) {
            return false;
        }

        return true;
    }
}
