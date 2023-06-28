<?php

namespace App\Core\BPMS\Shared\Database\Seeders;

use App\Core\User\Entities\User;
use BPM\Shared\Entities\Workflow\Workflow;
use BPM\Shared\Entities\Workflow\WorkflowState;
use Illuminate\Database\Seeder;
use BPM\Shared\Entities\Task;

class TaskTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Task::factory()
            ->set('creator_id', User::query()->inRandomOrder()->first()->getKey())
            ->set('owner_id', User::query()->inRandomOrder()->first()->getKey())
            ->set('workflow_id', Workflow::query()->inRandomOrder()->first()->getKey())
            ->set('workflow_state_id', WorkflowState::query()->inRandomOrder()->first()->getKey())
            ->count(3)
            ->create();
    }
}
