<?php

namespace App\Modules\BPM\Database\Seeders;

use App\Core\User\Entities\User;
use App\Modules\BPM\Entities\Workflow\Workflow;
use App\Modules\BPM\Entities\Workflow\WorkflowState;
use Illuminate\Database\Seeder;
use App\Modules\BPM\Entities\Task;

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
