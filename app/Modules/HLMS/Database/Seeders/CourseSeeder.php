<?php

namespace App\Modules\HLMS\Database\Seeders;

use App\Core\User\Database\Seeders\SevenGuysSeeder;
use App\Modules\HLMS\Entities\Course;
use App\Modules\HLMS\Enums\CourseStatus;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run()
    {
        Course::query()->firstOrCreate(['slug' => 'business-strategy'], [
            'created_by' => SevenGuysSeeder::getRandomUserId(),
            'name_en' => 'Business strategy',
            'name_fa' => 'استراتژی کسب و کار',
            'description' => 'مدیریت استراتژیک به عنوان یک حوزه مهم در علوم مدیریت، در دهه‌ی ۱۹۶۰ میلادی شکل گرفت. در ابتدا، این حوزه به عنوان یک رویکرد جدید در مدیریت شناخته شد که برای بهبود عملکرد کسب و کارها و سازمان‌ها استفاده می‌شود. اولین کتاب در این حوزه در سال ۱۹۶۲ توسط پروفسور آلفرد چندلر با نام “استراتژی و ساختار سازمانی” منتشر شد.',
            'teachers' => [],
            'price' => 3000000,
            'status' => CourseStatus::Active->value,
            'is_sequential' => 1,
        ]);
    }
}
