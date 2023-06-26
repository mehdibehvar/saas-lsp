<?php

namespace App\Core\BPMS\Shared\Database\Seeders;

use Illuminate\Database\Seeder;
use BPM\Shared\Entities\Workflow\Workflow;

class WorkflowSeeder extends Seeder
{
    public function run()
    {
        Workflow::factory()->count(rand(5, 7))->create();
    }
}
