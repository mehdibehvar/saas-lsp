<?php

namespace App\Modules\LMS\Faculty\Database\Seeders;

use App\Modules\LMS\Faculty\Entities\Faculty;
use Illuminate\Database\Seeder;

class FacultySeeder extends Seeder
{
    public function run()
    {
        Faculty::factory()->count(3)->create();
    }
}
