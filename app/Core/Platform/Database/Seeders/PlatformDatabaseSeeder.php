<?php

namespace App\Core\Platform\Database\Seeders;

use Illuminate\Database\Seeder;

class PlatformDatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
                        SettingsTableSeeder::class,
                        ProjectSettingsSeeder::class,
                        ThemesTableSeeder::class,
                    ]);
    }
}
