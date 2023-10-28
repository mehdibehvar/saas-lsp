<?php

namespace App\Modules\Gamification\Unit\Database\Seeders;

use App\Modules\Gamification\Unit\Enums\UnitType;
use Illuminate\Database\Seeder;
use App\Modules\Gamification\Unit\Entities\Unit;

class UnitTableSeeder extends Seeder
{
    public function run()
    {
        Unit::query()
            ->firstOrCreate(['name_en' => '7coin'], [
                'type' => UnitType::COIN,
                'name_fa' => 'سکه',
                'is_buyable' => 1,
                'is_cashable' => 1,
                'is_active' => 1,
                'price' => 1000,
                'payload' => ['title' => 'سکه دیگه،‌ عنوان می خواد چه کار', 'description' => 'فقط برای اینکه خالی نباشه'],
                'convert_conditions' => ['types' => ['cash', 'coupon'], 'can_convert' => 1, 'daily_limit' => 50000],
                'transfer_conditions' => ['positions' => ['employee'], 'daily_limit' => 50000, 'can_transfer' => 1],
                'icon_url' => ''
            ]);

        Unit::query()
            ->firstOrCreate(['name_en' => 'xp'], [
                'type' => UnitType::POINT,
                'name_fa' => 'تجربه',
                'is_buyable' => 0,
                'is_cashable' => 0,
                'is_active' => 1,
                'price' => 2500,
                'payload' => ['title' => 'سنچش درد درونی کاربران', 'description' => 'هرکس که تو را دید پر از عصیان شد<br />\r\nسهمش فقط آوارگی و تاوان شد<br />\r\nبیچاره نسیم راه خود را می رفت<br />\r\nپیچید میان زلف تــو طوفان شد!'],
                'convert_conditions' => ['types' => ['cash'], 'can_convert' => 0, 'daily_limit' => null],
                'transfer_conditions' => ['positions' => ['employee'], 'daily_limit' => null, 'can_transfer' => 0],
                'icon_url' => ''
            ]);
    }
}
