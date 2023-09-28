<?php

namespace Database\Seeders;

ini_set('memory_limit', '-1');

use App\Core\Access\Database\Seeders\InitRoleSeeder;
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
use App\Modules\Accounting\Database\Seeders\AccountingAccountsTableSeeder;
use App\Modules\Dashboard\Database\Seeders\WidgetTableSeeder;
use App\Modules\Gamification\Shared\Database\Seeders\GamificationDatabaseSeeder;
use App\Core\User\Database\Seeders\UserSeeder;
use App\Modules\HLMS\Database\Seeders\HlmsDatabaseSeeder;
use App\Modules\HR\Shared\Database\Seeders\SevenGuysEmployeeSeeder;
use App\Modules\LMS\Enrollment\Database\Seeders\EnrollmentSeeder;
use App\Modules\LMS\Faculty\Database\Seeders\FacultySeeder;
use App\Modules\LMS\Product\Database\Seeders\ProductSeeder;
use App\Modules\Marketing\Database\Seeders\MarketingDatabaseSeeder;
use App\Modules\Marketing\Database\Seeders\SeoSettingsSeeder;
use App\Modules\OKB\Database\Seeders\OKBDatabaseSeeder;
use App\Modules\SalesFlow\Payment\Database\Seeders\GatewaySeeder;
use App\Modules\Support\Database\Seeders\SupportDatabaseSeeder;
use App\Modules\Survey\Database\Seeders\SurveyCandidateSeeder;
use App\Modules\Survey\Database\Seeders\SurveySeeder;
use Illuminate\Database\Seeder;
use App\Modules\CMS\Database\Seeders\CMSDatabaseSeeder;
use App\Modules\Organization\Database\Seeders\OrganizationSeeder;
use Illuminate\Support\Facades\Cache;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        Cache::clear();

        $this->call([
            PersistToTableSeeder::class,
            InitRoleSeeder::class,
            PositionSeeder::class,
            EventsTableSeeder::class,
            EntitiesMapTableSeeder::class,
            SevenGuysSeeder::class,
            SevenGuysEmployeeSeeder::class,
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
            FacultySeeder::class,
            ProductSeeder::class,
//            EnrollmentSeeder::class,
            SurveyCandidateSeeder::class,
            SurveySeeder::class,
            AccountingAccountsTableSeeder::class,
            HlmsDatabaseSeeder::class,
            IconSeeder::class,
            QuickbarSeeder::class,
            MarketingDatabaseSeeder::class,
            WidgetTableSeeder::class,
            ServicesSettingsSeeder::class,
            GatewaySeeder::class,
            SeoSettingsSeeder::class,
            MonitoringSettingsSeeder::class,
            CustomStatusTableSeeder::class,
        ]);
    }
}
