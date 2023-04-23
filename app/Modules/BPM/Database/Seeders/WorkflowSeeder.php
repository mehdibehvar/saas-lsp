<?php

namespace App\Modules\BPM\Database\Seeders;

use Illuminate\Database\Seeder;
use App\Modules\BPM\Entities\Workflow\Workflow;

class WorkflowSeeder extends Seeder
{
    public function run()
    {
        Workflow::factory()->count(rand(5, 15))->create();
    }
}
