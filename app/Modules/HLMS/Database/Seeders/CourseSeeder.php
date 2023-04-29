<?php

namespace App\Modules\HLMS\Database\Seeders;

use App\Core\User\Entities\User;
use App\Modules\HLMS\Entities\Course;
use App\Modules\HLMS\Enums\CourseStatus;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run()
    {
        $usersIds = User::query()->take(5)->pluck('id');
        Course::factory()->create([
                                      'created_by' => $usersIds->random(),
                                      'slug' => 'swallow-harvard',
                                      'name_en' => 'swallow harvard',
                                      'name_fa' => 'هاروارد رو قورت بده',
                                      'description' => 'خریدن دروه یک میلیارد تومنی خودش خیلیه دیگه چی بیشتر از این می خوای؟',
                                      'teachers' => [1,2,3],
                                      'price' => 1000000000,
                                      'status' => CourseStatus::Draft->value,
                                  ]);

        $usersIds->each(fn($userId) => Course::factory()->create(['created_by' => $userId]));
    }
}
