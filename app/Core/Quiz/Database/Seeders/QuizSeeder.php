<?php

namespace App\Core\Quiz\Database\Seeders;

use App\Core\Quiz\Entities\Quiz;
use App\Core\Quiz\Enums\QuizType;
use App\Core\User\Entities\User;
use Illuminate\Database\Seeder;

class QuizSeeder extends Seeder
{
    public function run()
    {
        $users = User::query()->take(5)->pluck('id');

        Quiz::factory()->create([
            'created_by' => $users->random(),
            'type' => QuizType::MultiChoice,
            'entity_type' => 'Persona',
            'entity_id' => null,
            'is_wrapper' => true,
            'is_active' => true,
        ]);
    }
}
