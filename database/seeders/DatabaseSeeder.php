<?php

namespace Database\Seeders;

use App\Core\Access\Database\Seeders\RoleTableSeeder;
use App\Core\Database\Seeders\CoreDatabaseSeeder;
use App\Core\Term\Database\Seeders\TermTableSeeder;
use App\Core\User\Database\Seeders\UserSeeder;
use Illuminate\Database\Seeder;
use App\Modules\BPM\Database\Seeders\BPMDatabaseSeeder;
use App\Modules\CMS\Database\Seeders\CMSDatabaseSeeder;
use App\Modules\Gamification\Database\Seeders\GamificationDatabaseSeeder;
use App\Modules\Organization\Database\Seeders\OrganizationSeeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
                        RoleTableSeeder::class,
                        TermTableSeeder::class,
                        UserSeeder::class,
                        BPMDatabaseSeeder::class,
                        CMSDatabaseSeeder::class,
                        OrganizationSeeder::class,
                        UnitTableSeeder::class,
                        BadgeTableSeeder::class,
                        GiftTableSeeder::class,
                    ]);
    }
}
