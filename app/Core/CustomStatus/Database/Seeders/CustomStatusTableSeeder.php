<?php

namespace App\Core\CustomStatus\Database\Seeders;

use App\Core\CustomStatus\Entities\CustomStatus;
use App\Core\CustomStatus\Enums\CustomStatusEntity;
use App\Core\CustomStatus\Enums\CustomStatusPosition;
use App\Core\Term\Entities\Term;
use App\Core\Term\Enums\TermType;
use Illuminate\Database\Seeder;

class CustomStatusTableSeeder extends Seeder
{
    public function run()
    {
        $statuses = [
            [
                'name_fa' => 'پرداخت شده',
                'name_en' => 'paid',
                'entity_type' => CustomStatusEntity::ShopOrders->value,
                'position' => CustomStatusPosition::Start->value,
                'sort_order' => 1
            ],
            [
                'name_fa' => 'تایید شده',
                'name_en' => 'verified',
                'entity_type' => CustomStatusEntity::ShopOrders->value,
                'position' => CustomStatusPosition::Middle->value,
                'sort_order' => 2
            ],
            [
                'name_fa' => 'در حال آماده سازی',
                'name_en' => 'preparing',
                'entity_type' => CustomStatusEntity::ShopOrders->value,
                'position' => CustomStatusPosition::Middle->value,
                'sort_order' => 3
            ],
            [
                'name_fa' => 'در حال ارسال',
                'name_en' => 'shipping',
                'entity_type' => CustomStatusEntity::ShopOrders->value,
                'position' => CustomStatusPosition::Middle->value,
                'sort_order' => 4
            ],
            [
                'name_fa' => 'لغو شده',
                'name_en' => 'canceled',
                'entity_type' => CustomStatusEntity::ShopOrders->value,
                'position' => CustomStatusPosition::Failed->value,
                'sort_order' => 5
            ],
            [
                'name_fa' => 'برگشت داده شده',
                'name_en' => 'returned',
                'entity_type' => CustomStatusEntity::ShopOrders->value,
                'position' => CustomStatusPosition::Failed->value,
                'sort_order' => 6
            ],
            [
                'name_fa' => 'تحویل به مشتری',
                'name_en' => 'delivered',
                'entity_type' => CustomStatusEntity::ShopOrders->value,
                'position' => CustomStatusPosition::Success->value,
                'sort_order' => 7,
            ]
        ];

        foreach ($statuses as $status) {
            CustomStatus::firstOrCreate([
                'name_en' => $status['name_en'],
                'entity_type' => CustomStatusEntity::ShopOrders->value,
            ], $status);
        }
    }
}
