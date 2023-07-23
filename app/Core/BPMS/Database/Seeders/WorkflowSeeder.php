<?php

namespace App\Core\BPMS\Database\Seeders;

use App\Core\BPMS\Entities\Workflow;
use App\Core\User\Database\Seeders\SevenGuysSeeder;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class WorkflowSeeder extends Seeder
{
    public function run()
    {
        $userIds = SevenGuysSeeder::getRandomUserId(rand(5, 7));
        $positions = Position::query()->limit(10)->pluck('name_en')->toArray();
        $userIds->each(
            fn($id) => Workflow::factory()
                ->create([
                    'created_by' => $id,
                    'workflow_managers' => (array) Arr::random($positions, rand(1, 3)),
                    'allowed_initiators' => (array) Arr::random($positions, rand(1, 3)),
                ])
        );
    }
}
