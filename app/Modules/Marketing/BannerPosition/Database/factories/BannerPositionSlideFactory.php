<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\Marketing\BannerPosition\Database\factories;

use App\Modules\Marketing\BannerPosition\Entities\BannerPosition;
use App\Modules\Marketing\BannerPosition\Entities\BannerPositionSlides;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class BannerPositionSlideFactory extends Factory
{
    protected $model = BannerPositionSlides::class;

    public function definition(): array
    {
        return [
            'banner_position_id'         => BannerPosition::query()->inRandomOrder()->firstOrFail()->id,
            'link'                       => $this->faker->url(),
            'title'                      => $this->faker->sentence(3),
            'subtitle'                   => $this->faker->sentence(5),
            'color'                      => $this->faker->hexColor(),
            'bg_pattern'                 => $this->faker->numberBetween(1, 5),
            'starts_at'                  => Carbon::now()->subDays(1),
            'ends_at'                    => Carbon::now()->addDays(7),
            'display_time_counter_hours' => $this->faker->numberBetween(1, 72),
            'sort_order'                 => $this->faker->numberBetween(1, 100),
            'is_active'                  => true,
            'created_at'                 => Carbon::now(),
            'updated_at'                 => Carbon::now(),
        ];
    }
}
