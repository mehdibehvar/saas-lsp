<?php

namespace App\Modules\SalesFlow\Payment\Database\Seeders;

use App\Modules\SalesFlow\Payment\Entities\Gateway;
use Illuminate\Database\Seeder;

class GatewaySeeder extends Seeder
{
    public function run()
    {
        Gateway::query()
            ->firstOrCreate(['name_en' => 'Zarinpal'], [
                'name_fa' => 'زرین پال',
                'driver' => 'zarinpal',
                'is_active' => 1,
                'is_default' => 1,
                'auth_info' => [
                    'mode' => 'sandbox',
                    'merchantId' => 'a773f4ac-a6f7-11e9-b1b5-000c29344814',
                ],
            ]);
    }
}
