<?php

namespace App\Modules\HLMS\Database\Seeders;

use App\Modules\HLMS\Entities\Lesson;
use App\Modules\HLMS\Entities\Module;
use Illuminate\Database\Seeder;

class LessonSeeder extends Seeder
{
    public function run()
    {
        /** @var Module $module */
        $module = Module::query()->select(['id', 'created_by'])->first();
        Lesson::query()->firstOrCreate(['name_en' => 'Strategy definition'], [
            'module_id' => $module->id,
            'created_by' => $module->created_by,
            'name_fa' => 'تعریف استراتژی',
            'description' => 'استراتژی در اصطلاح عام، برنامه و دور نمایی از اهداف آینده است که یک موجودیت درجهت نیل به اهداف خود، آن استراتژی را تدوین و پیگیری می کند. اما در علم مدیریت، تدوین استراتژی همانا یکی از وظایف خطیر مدیریتی است که مبنای تصمیم گیری های حیاتی مدیران برای حفظ بقای سازمان و فعالیت آن می باشند.',
            'order' => 1,
            'is_active' => 1,
            'is_published' => 1,
        ]);

        Lesson::query()->firstOrCreate(['name_en' => 'Determining competitive strategies'], [
            'module_id' => $module->id,
            'created_by' => $module->created_by,
            'name_fa' => 'تعیین استراتژی‌های رقابتی',
            'description' => 'مایکل پورتر استاد دانشکده بازرگانی‌ هاروارد و متخصص در رقابت و استراتژی سازمانی است. مایکل پورتر در کتاب مزیت رقابتی خود تمرکز خود را از دیدگاه صنعت محور به دیدگاه شرکتی تغییر می‌دهد. نویسنده مدلی را برای استراتژی سازمانی معرفی می‌کند که مستقیماً ریشه در اقتصاد صنعتی دارد.',
            'order' => 2,
            'is_active' => 1,
            'is_published' => 1,
        ]);

        Lesson::query()->firstOrCreate(['name_en' => 'Implementation of strategies'], [
            'module_id' => $module->id,
            'created_by' => $module->created_by,
            'name_fa' => 'پیاده‌سازی استراتژی‌ها',
            'description' => 'منظور از پیاده‌سازی و اجرای استراتژی در سازمان، واقعی سازی نتایج تعیین شده در استراتژی در هر دو سطح شرکتی و کسب‌وکاری است. اگر شرکتی شایستگی‌ها، مزیت‌های نسبی و رقابتی و سبد کسب‌وکارهای طرح‌ریزی‌ شده‌ی خود را در عمل ایجاد کند، استراتژی‌هایش را پیاده‌سازی نموده است.',
            'order' => 3,
            'is_active' => 1,
            'is_published' => 1,
        ]);

        $modules = Module::query()
            ->where('id', '!=', $module->id)
            ->pluck('created_by', 'id');
        foreach ($modules as $moduleId => $userId) {
            foreach (range(1, rand(2, 4)) as $item) {
                Lesson::factory()
                    ->create([
                        'created_by' => $userId,
                        'module_id' => $moduleId,
                        'order' => $item,
                        'is_active' => 1,
                        'is_published' => 1,
                    ]);
            }
        }
    }
}
