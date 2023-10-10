<?php

namespace App\Core\BI\Database\Seeders;

use Illuminate\Database\Seeder;

class BiDatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            WidgetTableSeeder::class,
            DashboardTableSeeder::class,
        ]);
    }
}
