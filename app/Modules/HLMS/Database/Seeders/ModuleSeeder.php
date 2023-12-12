<?php

namespace App\Modules\HLMS\Database\Seeders;

use App\Core\User\Database\Seeders\SevenGuysSeeder;
use App\Modules\HLMS\Entities\Course;
use App\Modules\HLMS\Entities\Module;
use Illuminate\Database\Seeder;

class ModuleSeeder extends Seeder
{
    public function run()
    {
        /** @var Course $course */
        $course = Course::query()->select(['id', 'created_by'])->first();
        $creator = SevenGuysSeeder::getRandomUserId();
        Module::query()->firstOrCreate(['name_en' => 'Base strategy'], [
            'created_by' => $creator,
            'course_id' => $course->id,
            'name_fa' => 'استراتژی یعنی چه؟',
            'description' => 'استراتژی به معنی یک طرح عملیاتی برای رسیدن به هدف‌های مشخصی در کسب و کار است. این استراتژی شامل تعیین هدف‌ها، تحلیل بازار، تعیین نقاط قوت و ضعف، تعیین رقبا، تعیین مزیت رقابتی، استفاده از روش‌های مختلف بازاریابی و تبلیغات، تعیین استراتژی قیمت‌گذاری و غیره می‌شود.',
            'order' => 1,
            'is_active' => 1,
            'payload' => [],
        ]);
        Module::query()->firstOrCreate(['name_en' => 'Plan strategy'], [
            'created_by' => $creator,
            'course_id' => $course->id,
            'name_fa' => 'برنامه ریزی برای اهداف استراتژیک',
            'description' => 'برنامه ریزی استراتژیک به کسب‌و‌کارها کمک می‌کند تا اهداف و برنامه زمانی رسیدن به آن‌ها را تنظیم کنند. این برنامه اجازه می‌دهد تا بر نحوه عملکرد و تصمیم گیری‌ در سازمان تمرکز کنید. برنامه ریزی استراتژیک روشی سازمان‌یافته، سیستماتیک و هماهنگی در جهت برنامه ریزی برای دستیابی به اهداف مشخصی است.',
            'order' => 2,
            'is_active' => 1,
            'payload' => [],
        ]);
        Module::query()->firstOrCreate(['name_en' => 'Strategy in business'], [
            'created_by' => $creator,
            'course_id' => $course->id,
            'name_fa' => 'مبنای استراتژی در کسب و کار',
            'description' => 'این امر را می‌توان با استفاده از تجزیه و تحلیل ماتریس SWOT (به ترتیب مخفف عبارت‌های Strengths، Weaknesses، Opportunities و Threats به معنای نقاط قوت، نقاط ضعف، فرصت‌ها و تهدیدها) انجام داد. در واقع، اطلاعات به ‌دست‌ آمده از تجزیه و تحلیل ماتریس سوات به عنوان مبنایی برای تدوین استراتژی کسب و کار شرکت قرار می‌گیرد.',
            'order' => 3,
            'is_active' => 1,
            'payload' => [],
        ]);
        Module::query()->firstOrCreate(['name_en' => 'Strategy in business'], [
            'created_by' => $creator,
            'course_id' => $course->id,
            'name_fa' => 'مباحث استراتژی کسب و کار',
            'description' => 'استراتژی کسب و کار روشی مبتکرانه برای نمایش دارایی‌های منحصربه‌فرد، افزایش برتری و کمک به عملکرد اجزای شرکت است. این استراتژی خلاصه‌ای از اَعمال و تصمیم‌گیری‌هایی است که یک کمپانی آن‌ها را برنامه‌ریزی می‌کند تا برای رسیدن به اهداف تجاری خود انجامشان دهد.',
            'order' => 5,
            'is_active' => 1,
            'payload' => [],
        ]);
        Module::query()->firstOrCreate(['name_en' => 'End of Strategy'], [
            'created_by' => $creator,
            'course_id' => $course->id,
            'name_fa' => 'حرف آخر',
            'description' => 'اگر فکر می‌کنید که تفکر استراتژیک تنها برای مدیران ارشد است، دوباره به آن بیاندیشید.',
            'order' => 6,
            'is_active' => 1,
            'payload' => [],
        ]);
    }
}
