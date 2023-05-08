<?php

namespace App\Core\Quiz\Database\Seeders;

use App\Core\Quiz\Entities\Answersheet;
use App\Core\Quiz\Entities\Quiz;
use App\Core\User\Entities\User;
use Illuminate\Database\Seeder;

class AnswersheetSeeder extends Seeder
{
    public function run()
    {
        $users = User::query()->take(3)->pluck('id');
        $quizzes = Quiz::query()->take(5)->pluck('created_by', 'id');
        $users->each(
            fn($userId) => $quizzes->each(
                fn($creatorId, $quizId) => Answersheet::factory()->create([
                    'quiz_id' => $quizId,
                    'user_id' => $userId,
                    'corrected_by' => $creatorId,
                ])
            )
        );
    }
}
