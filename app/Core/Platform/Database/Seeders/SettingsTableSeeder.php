<?php

namespace App\Core\Platform\Database\Seeders;

use App\Core\Platform\Entities\Platform;
use App\Core\Platform\Entities\Setting;
use App\Core\Platform\Enums\PlatformType;
use App\Core\Platform\Enums\SettingType;
use Faker\Factory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;

class SettingsTableSeeder extends Seeder
{
    public function run()
    {
        Setting::forgetCache();

        Setting::query()
            ->firstOrCreate(['module' => 'product', 'sub_module' => 'product', 'key' => 'product_product_lms_product_supertype'], [
                'module' => 'product',
                'sub_module' => 'product',
                'title' => 'سوپرتایپ محصول آموزشی',
                'type' => 'select',
                'key' => 'product_product_lms_product_supertype',
                'options' => ['softskill' => 'مهارت نرم', 'functional' => 'کاربردی', 'technical' => 'تخصصی'],
                'hidden' => 0,
            ]);

        Artisan::call('module:persist-to-table');
        $fakerFa = Factory::create('fa_IR');
        $modules = Platform::query()
            ->with(['parent'])
            ->where('type', '=', PlatformType::Module)
            ->orWhere('type', '=', PlatformType::SubModule)
            ->get();
        foreach ($modules as $module) {
            $moduleName = $module->parent_id ? $module->parent->slug : $module->slug;
            $submodule = $module->parent_id ? $module->slug : null;
            $type = SettingType::cases()[rand(0, 7)];
            $isSelectable = in_array($type, [SettingType::Select, SettingType::CheckBox, SettingType::Radio]);
            Setting::query()->updateOrCreate([
                                                 'module' => $moduleName,
                                                 'sub_module' => $submodule,
                                                 'key' => $submodule ? "{$submodule}_test" : "{$moduleName}_test",
                                             ], [
                                                 'type' => $type,
                                                 'title' => "تست $module->name_fa",
                                                 'value' => $isSelectable ? null : 'test',
                                                 'options' => $isSelectable ? ['test' => 'test'] : null,
                                                 'description' => $fakerFa->realText(rand(50, 150)),
                                             ]);
        }
    }
}
