<?php

namespace App\Core\BPMS\Database\Seeders;

use App\Core\BPMS\Entities\Workflow;
use App\Core\User\Database\Seeders\SevenGuysSeeder;
use Illuminate\Database\Seeder;

class WorkflowSeeder extends Seeder
{
    public function run()
    {
        Workflow::factory()
            ->set('created_by', SevenGuysSeeder::getRandomUserId())
            ->set('workflow_manager', SevenGuysSeeder::getRandomUserId())
            ->count(rand(5, 7))->create();
    }
}
