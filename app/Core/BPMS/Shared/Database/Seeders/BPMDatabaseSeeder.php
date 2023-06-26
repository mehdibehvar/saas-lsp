<?php

namespace App\Core\BPMS\Shared\Database\Seeders;

use BPM\Shared\Database\Seeders\WorkflowSeeder;
use BPM\Shared\Database\Seeders\WorkflowStateSeeder;
use Illuminate\Database\Seeder;

class BPMDatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            WorkflowSeeder::class,
            WorkflowStateSeeder::class,
        ]);
    }
}
