<?php

namespace App\Core\Platform\Database\Seeders;

use App\Core\Platform\Entities\Platform;
use App\Core\Platform\Entities\Setting;
use App\Core\Platform\Enums\PlatformType;
use App\Core\Platform\Enums\SettingType;
use Faker\Factory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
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

        // Remove all test settings
        Setting::query()
            ->where('key', 'like', '%_test')
            ->delete();
    }
}
