<?php

namespace App\Core\CustomStatus\Database\Seeders;

use App\Core\CustomStatus\Entities\CustomStatus;
use App\Core\CustomStatus\Enums\CustomStatusEntity;
use App\Core\CustomStatus\Enums\CustomStatusPosition;
use Illuminate\Database\Seeder;

class CustomStatusTableSeeder extends Seeder
{
    public function run()
    {
        $statuses = [
            [
                'name_fa' => 'منتظر پرداخت',
                'name_en' => 'waiting',
                'entity_type' => CustomStatusEntity::ShopOrders->value,
                'position' => CustomStatusPosition::Start->value,
                'sort_order' => 1,
                'default_comment'=> 'کاربر #order.username# عزیز ، سفارش #order.hashid# در وضعیت منتظر پرداخت است'
            ],
            [
                'name_fa' => 'پرداخت شده',
                'name_en' => 'paid',
                'entity_type' => CustomStatusEntity::ShopOrders->value,
                'position' => CustomStatusPosition::Start->value,
                'sort_order' => 2,
                'default_comment'=>
                    'کاربر #order.username# عزیز ، سفارش #order.hashid# در وضعیت پرداخت شده قرار گرفته است',
            ],
            [
                'name_fa' => 'تایید شده',
                'name_en' => 'verified',
                'entity_type' => CustomStatusEntity::ShopOrders->value,
                'position' => CustomStatusPosition::Middle->value,
                'sort_order' => 3,
                'default_comment'=>
                    'کاربر #order.username# عزیز ، سفارش #order.hashid# در وضعیت تایید شده قرار گرفته است'
            ],
            [
                'name_fa' => 'در حال آماده سازی',
                'name_en' => 'preparing',
                'entity_type' => CustomStatusEntity::ShopOrders->value,
                'position' => CustomStatusPosition::Middle->value,
                'sort_order' => 4,
                'default_comment'=>
                    'کاربر #order.username# عزیز ، سفارش #order.hashid# در حال آماده سازی قرار گرفته است'
            ],
            [
                'name_fa' => 'ارسال شده',
                'name_en' => 'shipping',
                'entity_type' => CustomStatusEntity::ShopOrders->value,
                'position' => CustomStatusPosition::Middle->value,
                'sort_order' => 5,
                'default_comment'=>
                    'کاربر #order.username# عزیز ، سفارش #order.hashid# ارسال شده است'
            ],
            [
                'name_fa' => 'تحویل به مشتری',
                'name_en' => 'delivered',
                'entity_type' => CustomStatusEntity::ShopOrders->value,
                'position' => CustomStatusPosition::Success->value,
                'sort_order' => 6,
                'default_comment'=>
                    'کاربر #order.username# عزیز ، سفارش #order.hashid# تحویل داده شده است'
            ],
            [
                'name_fa' => 'پرداخت ناموفق',
                'name_en' => 'failed_payment',
                'entity_type' => CustomStatusEntity::ShopOrders->value,
                'position' => CustomStatusPosition::Failed->value,
                'sort_order' => 7,
                'default_comment'=>
                    'کاربر #order.username# عزیز ، سفارش #order.hashid# پرداخت ناموفق ثبت شده است'
            ],
            [
                'name_fa' => 'لغو شده',
                'name_en' => 'canceled',
                'entity_type' => CustomStatusEntity::ShopOrders->value,
                'position' => CustomStatusPosition::Failed->value,
                'sort_order' => 8,
                'default_comment'=>
                    'کاربر #order.username# عزیز ، سفارش #order.hashid# لغو شده است'
            ],
            [
                'name_fa' => 'برگشت داده شده',
                'name_en' => 'returned',
                'entity_type' => CustomStatusEntity::ShopOrders->value,
                'position' => CustomStatusPosition::Failed->value,
                'sort_order' => 9,
                'default_comment'=>
                    'کاربر #order.username# عزیز ، سفارش #order.hashid# برگشت داده شده است'
            ],
        ];

        foreach ($statuses as $status) {
            CustomStatus::updateOrCreate([
                'name_en' => $status['name_en'],
                'entity_type' => CustomStatusEntity::ShopOrders->value,
            ], $status);
        }
    }
}
