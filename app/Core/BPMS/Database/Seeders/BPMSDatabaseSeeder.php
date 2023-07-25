<?php

namespace App\Core\BPMS\Database\Seeders;

ini_set('memory_limit', '-1');

use Illuminate\Database\Seeder;

class BPMSDatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            WorkflowSeeder::class,
            WorkflowStateSeeder::class,
            WorkflowVariableSeeder::class,
        ]);
    }
}
