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

namespace Database\Seeders;

use App\Core\BI\Database\Seeders\BiDatabaseSeeder;
use App\Core\BPMS\Database\Seeders\BPMSSettingsSeeder;
use App\Core\CustomStatus\Database\Seeders\CustomStatusTableSeeder;
use App\Core\Platform\Database\Seeders\MonitoringSettingsSeeder;
use App\Core\Platform\Database\Seeders\ProjectSettingsSeeder;
use App\Core\Platform\Database\Seeders\ServicesSettingsSeeder;
use App\Core\Platform\Database\Seeders\SettingsTableSeeder;
use App\Core\Platform\Database\Seeders\ThemesTableSeeder;
use App\Core\Platform\EntitiesMap\Database\Seeders\EntitiesMapTableSeeder;
use App\Core\Platform\Event\Database\Seeders\EventsTableSeeder;
use App\Core\Platform\Icon\Database\Seeders\IconSeeder;
use App\Modules\Marketing\Seo\Database\Seeders\SeoSettingsSeeder;
use App\Modules\SalesFlow\Payment\Database\Seeders\GatewaySeeder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;

class TestDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Cache::clear();
        // *****
        // EVERYTHING SHOULD BE firstOrCreate
        // *****
	// Artisan::call('module:persist-to-table');
	//  Artisan::call('module:persist-to-table');
        Artisan::call('module:init-roles');

        $this->call([
            PositionSeeder::class,
            UsersSeeder::class,
        ]);

        $this->call([
            SettingSeeder::class,
            SettingsTableSeeder::class,
            ProjectSettingsSeeder::class,
            EventsTableSeeder::class,
            EntitiesMapTableSeeder::class,
            BiDatabaseSeeder::class,
            ServicesSettingsSeeder::class,
            GatewaySeeder::class,
            SeoSettingsSeeder::class,
            MonitoringSettingsSeeder::class,
            BPMSSettingsSeeder::class,
//            CustomStatusTableSeeder::class,
//            ThemesTableSeeder::class,
//            IconSeeder::class,
        ]);
    }
}
