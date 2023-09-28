<?php

namespace App\Core\Location\Database\Seeders;

use App\Modules\Survey\Entities\Candidate;
use App\Modules\Survey\Entities\Survey;
use App\Modules\Survey\Enums\SurveyShowType;
use App\Modules\Survey\Enums\SurveyStatus;
use App\Modules\Survey\Enums\SurveyType;
use Illuminate\Database\Seeder;

class ProvinceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \Illuminate\Support\Facades\DB::unprepared(file_get_contents(__DIR__.'/../provinces.sql'));
    }
}
