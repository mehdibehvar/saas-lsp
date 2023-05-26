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
        Course::query()->firstOrCreate([
            'created_by' => User::query()->inRandomOrder()->first()->getKey(),
            'slug' => 'business-strategy',
            'name_en' => 'Business strategy',
            'name_fa' => 'استراتژی کسب و کار',
            'description' => 'مدیریت استراتژیک به عنوان یک حوزه مهم در علوم مدیریت، در دهه‌ی ۱۹۶۰ میلادی شکل گرفت. در ابتدا، این حوزه به عنوان یک رویکرد جدید در مدیریت شناخته شد که برای بهبود عملکرد کسب و کارها و سازمان‌ها استفاده می‌شود. اولین کتاب در این حوزه در سال ۱۹۶۲ توسط پروفسور آلفرد چندلر با نام “استراتژی و ساختار سازمانی” منتشر شد.',
            'teachers' => [],
            'price' => 3000000,
            'status' => CourseStatus::Active->value,
        ]);
//        $usersIds = User::query()->take(6)->pluck('id');
//        $usersIds->each(
//            fn($userId) => Course::factory()
//                ->create(['created_by' => $userId])
//        );
    }
}
