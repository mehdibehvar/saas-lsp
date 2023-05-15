<?php

namespace App\Modules\LMS\Enrollment\Database\Seeders;

use App\Modules\LMS\Enrollment\Entities\Enrollment;
use Illuminate\Database\Seeder;

class EnrollmentSeeder extends Seeder
{
    public function run()
    {
        Enrollment::factory()->count(2)->create();
    }
}
