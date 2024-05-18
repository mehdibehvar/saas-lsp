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

ini_set('memory_limit', '-1');

use App\Core\Access\Database\Seeders\InitRoleSeeder;
use App\Core\BI\Database\Seeders\BiDatabaseSeeder;
use App\Core\BPMS\Database\Seeders\BPMSDatabaseSeeder;
use App\Core\Comment\Database\Seeders\CommentTableSeeder;
use App\Core\CustomStatus\Database\Seeders\CustomStatusTableSeeder;
use App\Core\General\Database\Seeders\PersistToTableSeeder;
use App\Core\Persona\Database\Seeders\PersonaTableSeeder;
use App\Core\Platform\Database\Seeders\MonitoringSettingsSeeder;
use App\Core\Platform\Database\Seeders\PlatformDatabaseSeeder;
use App\Core\Platform\Database\Seeders\ServicesSettingsSeeder;
use App\Core\Platform\EntitiesMap\Database\Seeders\EntitiesMapTableSeeder;
use App\Core\Platform\Event\Database\Seeders\EventsTableSeeder;
use App\Core\Platform\Icon\Database\Seeders\IconSeeder;
use App\Core\Platform\Quickbar\Database\Seeders\QuickbarSeeder;
use App\Core\Term\Database\Seeders\TermTableSeeder;
use App\Core\User\Database\Seeders\SevenGuysSeeder;
use App\Core\User\Database\Seeders\UserSeeder;
use App\Modules\CMS\Database\Seeders\CMSDatabaseSeeder;
use App\Modules\Gamification\Shared\Database\Seeders\GamificationDatabaseSeeder;
use App\Modules\HLMS\Database\Seeders\HlmsDatabaseSeeder;
use App\Modules\HR\Shared\Database\Seeders\SevenGuysEmployeeSeeder;
use App\Modules\LMS\Faculty\Database\Seeders\FacultySeeder;
use App\Modules\LMS\Product\Database\Seeders\ProductSeeder;
use App\Modules\Marketing\Database\Seeders\MarketingDatabaseSeeder;
use App\Modules\Marketing\Seo\Database\Seeders\SeoSettingsSeeder;
use App\Modules\OKB\Database\Seeders\OKBDatabaseSeeder;
use App\Modules\Organization\Database\Seeders\OrganizationSeeder;
use App\Modules\SalesFlow\Payment\Database\Seeders\GatewaySeeder;
use App\Modules\Support\Database\Seeders\SupportDatabaseSeeder;
use App\Modules\Survey\Database\Seeders\SurveyCandidateSeeder;
use App\Modules\Survey\Database\Seeders\SurveySeeder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Cache::clear();

        $this->call([
            PersistToTableSeeder::class,
            InitRoleSeeder::class,
            PositionSeeder::class,
            EventsTableSeeder::class,
            EntitiesMapTableSeeder::class,
            SevenGuysSeeder::class,
//            SevenGuysEmployeeSeed::class,
            UserSeeder::class,
            PlatformDatabaseSeeder::class,
            PersonaTableSeeder::class,
            SupportDatabaseSeeder::class,
            OKBDatabaseSeeder::class,
            BPMSDatabaseSeeder::class,
            TermTableSeeder::class,
            CMSDatabaseSeeder::class,
            CommentTableSeeder::class,
            OrganizationSeeder::class,
            GamificationDatabaseSeeder::class,
//            FacultySeeder::class,
            ProductSeeder::class,
            // EnrollmentSeeder::class,
            SurveyCandidateSeeder::class,
            SurveySeeder::class,
            HlmsDatabaseSeeder::class,
            IconSeeder::class,
            QuickbarSeeder::class,
            MarketingDatabaseSeeder::class,
            BiDatabaseSeeder::class,
            ServicesSettingsSeeder::class,
            GatewaySeeder::class,
            SeoSettingsSeeder::class,
            MonitoringSettingsSeeder::class,
            CustomStatusTableSeeder::class,
        ]);
    }
}
