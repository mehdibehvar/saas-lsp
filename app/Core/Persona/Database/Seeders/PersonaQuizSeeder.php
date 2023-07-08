<?php

namespace App\Core\Persona\Database\Seeders;

use App\Core\Persona\Entities\Persona;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use App\Core\Quiz\Entities\Question;
use App\Core\Quiz\Entities\Quiz;
use App\Core\Quiz\Enums\QuestionType;
use App\Core\Quiz\Enums\QuizType;
use App\Core\User\Database\Seeders\SevenGuysSeeder;
use Illuminate\Database\Seeder;

class PersonaQuizSeeder extends Seeder
{
    public function run()
    {
        $quiz = Quiz::query()
            ->firstOrCreate(['entity_type' => EntitiesMap::getTableName(Persona::class)], [
                'created_by' => SevenGuysSeeder::getRandomUserId(),
                'type' => QuizType::MultiChoice,
                'entity_id' => null,
                'is_wrapper' => true,
                'is_active' => true,
            ]);

        Question::factory()
            ->count(rand(3, 5))
            ->create([
                'quiz_id' => $quiz->id,
                'answer_description' => null,
                'max_point' => 0,
                'is_survey' => 1,
                'difficulty_level' => null,
                'media' => null,
                'group' => null,
                'type' => QuestionType::MultiChoice->value,
            ]);
    }
}
