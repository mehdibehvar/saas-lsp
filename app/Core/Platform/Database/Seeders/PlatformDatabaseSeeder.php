<?php

namespace App\Core\Platform\Database\Seeders;

use App\Core\Platform\Entities\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;

class PlatformDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Setting::firstOrCreate(['module' => 'product', 'sub_module' => 'product', 'key' => 'product_product_lms_product_supertype'], [
            'module' => 'product',
            'sub_module' => 'product',
            'title' => 'سوپرتایپ محصول آموزشی',
            'type' => 'select',
            'key' => 'product_product_lms_product_supertype',
            'options' => '{"softskill": "مهارت نرم\r","functional": "کاربردی","technichal": "تخصصی\r"}',
            'hidden' => 0,
        ]);
    }
}
