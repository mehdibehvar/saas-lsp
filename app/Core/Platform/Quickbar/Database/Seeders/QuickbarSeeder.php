<?php

namespace App\Core\Platform\Quickbar\Database\Seeders;

use App\Core\Platform\Icon\Entities\Icon;
use App\Core\Platform\Quickbar\Entities\QuickbarLink;
use Illuminate\Database\Seeder;

class QuickbarSeeder extends Seeder
{
    public function run()
    {
        QuickbarLink::query()
            ->firstOrCreate([
                'user_id' => null,
                'icon_class' => Icon::query()->where('class', '=', 'si-home-r')->first()->class,
                'title' => 'خانه',
                'url' => url(''),
                'order' => 1,
                'is_active' => 1,
                'is_global' => 1,
                'is_external' => 0,
                'is_custom_link' => 1,
            ]);
    }
}
