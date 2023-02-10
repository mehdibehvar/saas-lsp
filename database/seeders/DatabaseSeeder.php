<?php

namespace Database\Seeders;

use App\Core\Database\Seeders\CoreDatabaseSeeder;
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
                        CoreDatabaseSeeder::class,
                        BPMDatabaseSeeder::class,
                        CMSDatabaseSeeder::class,
                        OrganizationSeeder::class,
                        GamificationDatabaseSeeder::class,
                    ]);
    }
}
