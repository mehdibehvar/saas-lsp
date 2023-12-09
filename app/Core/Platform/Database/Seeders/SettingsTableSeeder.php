<?php

namespace App\Core\Platform\Database\Seeders;

use App\Core\Platform\Entities\Setting;
use Illuminate\Database\Seeder;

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
