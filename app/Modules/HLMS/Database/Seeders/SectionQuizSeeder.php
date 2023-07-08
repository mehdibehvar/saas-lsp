<?php

namespace App\Modules\HLMS\Database\Seeders;

use App\Core\Quiz\Entities\Answer;
use App\Core\Quiz\Entities\Answersheet;
use App\Core\Quiz\Entities\Question;
use App\Core\Quiz\Entities\Quiz;
use App\Core\Quiz\Enums\AnswersheetStatus;
use App\Core\Quiz\Enums\AnswerStatus;
use App\Core\Quiz\Enums\QuestionType;
use App\Core\Quiz\Enums\QuizType;
use App\Modules\HLMS\Entities\Section;
use Illuminate\Database\Seeder;

class SectionQuizSeeder extends Seeder
{
    public function run()
    {
        /* @var Section $section */
        $section = Section::query()->orderBy('id')->first();

        $course = $section->lesson->module->course;
        $subscriptionUser = $course->subscriptions->first();

        /* @var Quiz $quiz */
        $quiz = Quiz::query()
            ->firstOrCreate(['entity_type' => 'hlms_sections'], [
                'created_by' => $section->created_by,
                'entity_id' => $section->id,
                'is_wrapper' => 1,
                'is_active' => 1,
                'type' => QuizType::Hybrid,
            ]);

        $q1 = Question::query()
            ->firstOrCreate(['question' => '<p>آیا از مطالعه تاریخچه استراتژی لذت بردی؟</p>'], [
                'quiz_id' => $quiz->id,
                'type' => QuestionType::MultiChoice->value,
                'payload' => [
                    'options' => [
                        ['text' => 'صد در صد', 'is_correct' => 1],
                        ['text' => 'هنوز تصمیم نگرفتم', 'is_correct' => 0],
                        ['text' => 'متوجه نشدم', 'is_correct' => 0],
                        ['text' => 'نخواندم هنوز', 'is_correct' => 0],
                    ]
                ],
                'max_point' => 3,
                'is_survey' => 0,
                'do_shared' => 1,
            ]);

        $q2 = Question::query()
            ->firstOrCreate(['question' => '<p>بصورت خلاصه توضیح برداشت خود را از مقاله شرح دهید:</p>'], [
                'quiz_id' => $quiz->id,
                'type' => QuestionType::Descriptive->value,
                'payload' => ['max_words' => 2500, 'min_words' => 150],
                'max_point' => 2,
                'is_survey' => 0,
                'do_shared' => 1,
            ]);

        $q3 = Question::query()
            ->firstOrCreate(['question' => '<p>چقدر از کیفیفت محتوا راضی بودید؟</p>'], [
                'quiz_id' => $quiz->id,
                'type' => QuestionType::Likert->value,
                'payload' => '{"left_tag": "خیلی ضعیف","max_range": "5","right_tag": "عالی"}',
                'max_point' => 0,
                'is_survey' => 1,
                'do_shared' => 1,
            ]);

        $answersheet = Answersheet::query()->firstOrCreate([
            'quiz_id' => $quiz->id,
            'user_id' => $subscriptionUser->id,
            'status' => AnswersheetStatus::AwaitingCorrection->value,
            'starts_at' => now(),
            'ends_at' => now()->addMinutes(15)
        ]);

        Answer::query()->firstOrCreate(['question_id' => $q1->id], [
            'quiz_id' => $quiz->id,
            'user_id' => $subscriptionUser->id,
            'answersheet_id' => $answersheet->id,
            'answer' => ['نخواندم هنوز'],
            'status' => AnswerStatus::Incorrect->value,
            'point' => 0,
        ]);
        Answer::query()->firstOrCreate(['question_id' => $q2->id], [
            'quiz_id' => $quiz->id,
            'user_id' => $subscriptionUser->id,
            'answersheet_id' => $answersheet->id,
            'answer' => 'مقاله رو هنوز نخواندم',
            'status' => AnswerStatus::Pending->value,
        ]);
        Answer::query()->firstOrCreate(['question_id' => $q3->id], [
            'quiz_id' => $quiz->id,
            'user_id' => $subscriptionUser->id,
            'answersheet_id' => $answersheet->id,
            'answer' => 5,
            'status' => AnswerStatus::Survey->value,
            'point' => 0,
        ]);
    }
}
