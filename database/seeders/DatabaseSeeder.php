<?php

namespace Database\Seeders;

use Core\Database\Seeders\CoreDatabaseSeeder;
use Illuminate\Database\Seeder;
use Modules\BPM\Database\Seeders\BPMDatabaseSeeder;
use Modules\CMS\Database\Seeders\CMSDatabaseSeeder;
use Modules\Gamification\Database\Seeders\GamificationDatabaseSeeder;
use Modules\Organization\Database\Seeders\OrganizationSeeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
                        CoreDatabaseSeeder::class,
                        BPMDatabaseSeeder::class,
                        CMSDatabaseSeeder::class,
                        OrganizationSeeder::class,
                        GamificationDatabaseSeeder::class,
                    ]);
    }
}
