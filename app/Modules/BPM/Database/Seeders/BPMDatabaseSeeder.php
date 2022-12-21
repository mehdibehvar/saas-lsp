<?php

namespace Modules\BPM\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;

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
