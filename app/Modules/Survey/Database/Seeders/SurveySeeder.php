<?php

namespace App\Modules\Survey\Database\Seeders;

use App\Modules\Survey\Entities\Candidate;
use App\Modules\Survey\Entities\Survey;
use App\Modules\Survey\Enums\SurveyShowType;
use App\Modules\Survey\Enums\SurveyStatus;
use App\Modules\Survey\Enums\SurveyType;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;

class SurveySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $simpleForm = Survey::firstOrCreate([
            'slug' => 'psychology-form'
        ], [
            'type' => SurveyType::SimpleForm,
            'title' => 'فرم مشاوره',
            'content' => 'لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ و با استفاده از طراحان گرافیک است.',
            'show_type' => SurveyShowType::MassShow->value,
            'status' => SurveyStatus::Published->value,
            'starts_at' => now(),
            'ends_at' => now()->addYear(),
        ]);
        $smartForm = Survey::firstOrCreate([
            'slug' => 'talent-survey'
        ], [
            'type' => SurveyType::SmartForm,
            'title' => 'فرم هوشمند استعداد سنجی',
            'content' => 'لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ و با استفاده از طراحان گرافیک است.',
            'show_type' => SurveyShowType::MassShow->value,
            'status' => SurveyStatus::Published->value,
            'max_recommendations' => 3,
            'delay_show_candidate' => 1,
            'starts_at' => now(),
            'ends_at' => now()->addYear(),
        ]);
        $candidates = Candidate::all()->pluck('id');
        $smartForm->candidates()->sync($candidates);

        $quiz = Survey::firstOrCreate([
            'slug' => 'php-quiz'
        ], [
            'type' => SurveyType::Quiz,
            'title' => 'آزمون تعیین سطح PHP',
            'content' => 'لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ و با استفاده از طراحان گرافیک است.',
            'show_type' => SurveyShowType::MassShow->value,
            'status' => SurveyStatus::Published->value,
            'quiz_success_percent' => 50,
            'max_answer_time' => 120,
            'starts_at' => now(),
            'ends_at' => now()->addYear(),
        ]);


        // $this->call("OthersTableSeeder");
    }
}
