<?php

namespace App\Core\Quiz\Database\Seeders;

use App\Core\Quiz\Entities\Quiz;
use App\Core\User\Entities\User;
use Illuminate\Database\Seeder;

class QuizSeeder extends Seeder
{
    public function run()
    {
        $users = User::query()->take(5)->pluck('id');
        $users->each(
            fn($userId) => Quiz::factory()
                ->count(rand(1,4))->create(['created_by' => $userId, 'entity_type' => 'Persona'])
        );
    }
}
