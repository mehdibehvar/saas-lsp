<?php

declare(strict_types=1);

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
use App\Helpers\DBStatus;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class DBUtilities
{
    public static function isPlatformLoaded(): bool
    {
        if (!DBStatus::isDatabaseReady()) {
            Log::error('Database is not accessible!');

            return false;
        }

        if (!DBStatus::isRedisReady()) {
            Log::error('Redis is not accessible!');

            return false;
        }

        if (Cache::get('is_platform_table_loaded', false)) {
            return true;
        }

        if (!self::checkTable((new Platform())->getTable())) {
            Log::error('The platform table is not accessible!');
            return false;
        }

        return Cache::rememberForever(
            'is_platform_table_loaded',
            static function () {
                return true;
            }
        );
    }

    public static function isEntitiesMapped(): bool
    {
        if (!self::isPlatformLoaded()) {
            return false;
        }

        if (Cache::get('is_entities_mapped', false)) {
            return true;
        }

        if (!self::checkTable((new EntitiesMap())->getTable())) {
            Log::error('The EntitiesMap table is not accessible!');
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
        if (!Schema::hasTable($tableName)) {
            Log::error("The {$tableName} doesn't exists!");

            return false;
        }


        if (0 === DB::table($tableName)->count()) {
            Log::error("The {$tableName} is empty!");

            return false;
        }

        return true;
    }
}
