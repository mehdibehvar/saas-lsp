<?php

namespace App\Modules\HLMS\Database\Seeders;

use App\Core\User\Entities\User;
use App\Modules\HLMS\Entities\Course;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run()
    {
        $usersIds = User::query()->take(6)->pluck('id');
        $usersIds->each(
            fn($userId) => Course::factory()
                ->create(['created_by' => $userId])
        );
    }
}
