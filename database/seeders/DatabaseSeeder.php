<?php

namespace Database\Seeders;

use App\Core\Persona\Database\Seeders\PersonaTableSeeder;
use App\Modules\Gamification\Gift\Database\Seeders\GiftTableSeeder;
use App\Modules\Gamification\Badge\Database\Seeders\BadgeTableSeeder;
use App\Modules\Gamification\Unit\Database\Seeders\UnitTableSeeder;
use App\Core\Access\Database\Seeders\RoleTableSeeder;
use App\Core\Database\Seeders\CoreDatabaseSeeder;
use App\Core\Term\Database\Seeders\TermTableSeeder;
use App\Core\User\Database\Seeders\UserSeeder;
use App\Modules\OKB\Database\Seeders\OKBDatabaseSeeder;
use App\Modules\Support\Database\Seeders\SupportDatabaseSeeder;
use Illuminate\Database\Seeder;
use App\Modules\BPM\Database\Seeders\BPMDatabaseSeeder;
use App\Modules\CMS\Database\Seeders\CMSDatabaseSeeder;
use App\Modules\Gamification\Database\Seeders\GamificationDatabaseSeeder;
use App\Modules\Organization\Database\Seeders\OrganizationSeeder;
use Illuminate\Support\Facades\Artisan;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        //Artisan::command('fetch:events');

        $this->call([
                        RoleTableSeeder::class,
                        UserSeeder::class,
                        PersonaTableSeeder::class,
                        SupportDatabaseSeeder::class,
                        OKBDatabaseSeeder::class,
                        BPMDatabaseSeeder::class,
                        CMSDatabaseSeeder::class,
                        OrganizationSeeder::class,
                        UnitTableSeeder::class,
                        BadgeTableSeeder::class,
                        GiftTableSeeder::class,
                        TermTableSeeder::class,
                    ]);
    }
}
