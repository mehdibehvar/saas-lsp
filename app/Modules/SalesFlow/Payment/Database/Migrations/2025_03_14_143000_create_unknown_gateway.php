<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        DB::table('salesflow_payment_gateways')->updateOrInsert(
            [
                'name_en' => 'unknown',
                'driver' => 'unknown',
            ],
            [
                'name_en' => 'unknown',
                'name_fa' => 'نامشخص',
                'driver' => 'unknown',
                'auth_info' => json_encode([
                    'description' => 'صرفا جهت انتقال داده استفاده می‌شود. سایر استفاده‌ها بدون هماهنگی ممنوع است.'
                ]),
                'is_active' => 0,
                'is_default' => 0,
            ]
        );
    }

    public function down()
    {
        DB::table('salesflow_payment_gateways')
            ->where('name_en', 'unknown')
            ->where('driver', 'unknown')
            ->delete();
    }
};
