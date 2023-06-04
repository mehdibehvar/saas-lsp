<?php

namespace App\Modules\LMS\Faculty\Database\Seeders;

use App\Core\User\Database\Seeders\SevenGuysSeeder;
use App\Modules\LMS\Faculty\Entities\Faculty;
use Illuminate\Database\Seeder;

class FacultySeeder extends Seeder
{
    public function run()
    {
        $userIds = SevenGuysSeeder::getRandomUserId(3);
        $userIds->each(fn($userId) => Faculty::factory()
            ->create([
                'user_id' => $userId
            ]));
    }
}
