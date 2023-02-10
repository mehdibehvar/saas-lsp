<?php

namespace App\Modules\BPM\Database\Seeders;

use Illuminate\Database\Seeder;

class BPMDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            WorkflowSeeder::class,
            WorkflowStateSeeder::class,
        ]);
    }
}
