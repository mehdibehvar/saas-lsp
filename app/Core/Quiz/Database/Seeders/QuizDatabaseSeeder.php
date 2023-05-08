<?php

namespace App\Core\Quiz\Database\Seeders;

ini_set('memory_limit', '-1');

use Illuminate\Database\Seeder;

class QuizDatabaseSeeder extends Seeder
{
    public function run()
    {
        return $this->call([
            QuizSeeder::class,
            QuestionSeeder::class,
            AnswersheetSeeder::class,
            AnswerSeeder::class,
        ]);
    }
}
