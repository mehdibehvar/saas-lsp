<?php

namespace App\Modules\Gamification\Badge\Database\Seeders;

use Illuminate\Database\Seeder;
use App\Modules\Gamification\Badge\Entities\Badge;

class BadgeTableSeeder extends Seeder
{
    public function run()
    {
        Badge::query()
            ->firstOrCreate(['name_en' => 'one thousand strong'], [
                'name_fa' => 'هزار قدرت',
                'icon_image' => 'test',
                'is_active' => 1,
                'badge_group' => 'قدرت',
                'order_in_group' => 1,
                'assignment_conditions' => ['positions' => ['user'], 'required_units' => [1 => 12]],
                'payload' => [
                    'title' => 'این کاربر یک هزار قدرت کسب کرده و کار درستی نکرده',
                    'description' => 'این کاربر یک هزار قدرت کسب کرده و کار درستی نکرده این کاربر یک هزار قدرت کسب کرده و کار درستی نکرده این کاربر یک هزار قدرت کسب کرده و کار درستی نکرده این کاربر یک هزار قدرت کسب کرده و کار درستی نکرده این کاربر یک هزار قدرت کسب کرده و کار درستی نکرده'
                ],
            ]);

        Badge::query()
            ->firstOrCreate(['name_en' => 'ten thousand strong'], [
                'name_fa' => 'ده هزار قدرت',
                'icon_image' => 'test',
                'is_active' => 1,
                'badge_group' => 'قدرت',
                'order_in_group' => 10,
                'assignment_conditions' => ['positions' => ['user'], 'required_units' => [1 => 120]],
                'payload' => [
                    'title' => 'این کاربر ده هزار قدرت کسب کرده و حریف می طلبد',
                    'description' => 'این کاربر ده هزار قدرت کسب کرده و حریف می طلبد این کاربر ده هزار قدرت کسب کرده و حریف می طلبد این کاربر ده هزار قدرت کسب کرده و حریف می طلبد این کاربر ده هزار قدرت کسب کرده و حریف می طلبد'
                ],
            ]);
    }
}
