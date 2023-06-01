<?php

namespace Database\Seeders;

ini_set('memory_limit', '-1');

use App\Core\Persona\Database\Seeders\PersonaTableSeeder;
use App\Core\Platform\Database\Seeders\PlatformDatabaseSeeder;
use App\Core\Platform\Event\Database\Seeders\EventsTableSeeder;
use App\Core\Platform\Icon\Database\Seeders\IconSeeder;
use App\Core\Platform\Quickbar\Database\Seeders\QuickbarSeeder;
use App\Core\Quiz\Database\Seeders\QuizDatabaseSeeder;
use App\Core\User\Database\Seeders\SevenGuysSeeder;
use App\Modules\Accounting\Database\Seeders\AccountingAccountsTableSeeder;
use App\Modules\Gamification\Gift\Database\Seeders\GiftTableSeeder;
use App\Modules\Gamification\Badge\Database\Seeders\BadgeTableSeeder;
use App\Modules\Gamification\Unit\Database\Seeders\UnitTableSeeder;
use App\Core\Access\Database\Seeders\RoleTableSeeder;
use App\Core\Term\Database\Seeders\TermTableSeeder;
use App\Core\User\Database\Seeders\UserSeeder;
use App\Modules\HLMS\Database\Seeders\HlmsDatabaseSeeder;
use App\Modules\HR\Shared\Database\Seeders\SevenGuysEmployeeSeeder;
use App\Modules\LMS\Enrollment\Database\Seeders\EnrollmentSeeder;
use App\Modules\LMS\Faculty\Database\Seeders\FacultySeeder;
use App\Modules\LMS\Product\Database\Seeders\ProductItemSeeder;
use App\Modules\LMS\Product\Database\Seeders\ProductSeeder;
use App\Modules\Marketing\Database\Seeders\MarketingDatabaseSeeder;
use App\Modules\OKB\Database\Seeders\OKBDatabaseSeeder;
use App\Modules\Support\Database\Seeders\SupportDatabaseSeeder;
use App\Modules\Survey\Database\Seeders\SurveyCandidateSeeder;
use App\Modules\Survey\Database\Seeders\SurveySeeder;
use Illuminate\Database\Seeder;
use App\Modules\BPM\Database\Seeders\BPMDatabaseSeeder;
use App\Modules\CMS\Database\Seeders\CMSDatabaseSeeder;
use App\Modules\Organization\Database\Seeders\OrganizationSeeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        Cache::clear();

        #Artisan::call('module:persist-to-table');
        #Artisan::call('module:persist-to-table');
        Artisan::call('module:init-roles');

        $this->call([
            SevenGuysSeeder::class,
            SevenGuysEmployeeSeeder::class,
            EventsTableSeeder::class,
            PlatformDatabaseSeeder::class,
            RoleTableSeeder::class,
            UserSeeder::class,
            PersonaTableSeeder::class,
            SupportDatabaseSeeder::class,
            OKBDatabaseSeeder::class,
            BPMDatabaseSeeder::class,
            #CMSDatabaseSeeder::class,
            OrganizationSeeder::class,
            UnitTableSeeder::class,
            BadgeTableSeeder::class,
            GiftTableSeeder::class,
            TermTableSeeder::class,
            FacultySeeder::class,
            ProductSeeder::class,
            ProductItemSeeder::class,
            EnrollmentSeeder::class,
            SurveyCandidateSeeder::class,
            SurveySeeder::class,
            AccountingAccountsTableSeeder::class,
            PositionSeeder::class,
            #HlmsDatabaseSeeder::class,
            QuizDatabaseSeeder::class,
            IconSeeder::class,
            QuickbarSeeder::class,
            MarketingDatabaseSeeder::class,
        ]);
    }
}
