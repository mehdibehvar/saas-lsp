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

namespace App\Modules\CMS\Database\Factories;

use App\Modules\CMS\Entities\Hook;
use App\Modules\CMS\Enums\HookDownloadType;
use App\Modules\CMS\Enums\HookStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

class HooksFactory extends Factory
{
    protected $model = Hook::class;

    public function definition()
    {
        $faker_fa = \Faker\Factory::create('fa_IR');
        $title_en = $this->faker->unique()->realText(random_int(20, 25));
        $title_fa = $faker_fa->realText(random_int(30, 50));

        return [
            'slug'        => $this->faker->unique()->slug(),
            'title_fa'    => $title_fa,
            'title_en'    => $title_en,
            'description' => $faker_fa->realText(800),
            'file'        => 'examples/file.pdf',
            'banner'      => 'examples/banner.jpg',
            'persona_id'  => null,
            'status'      => $this->faker->randomElement(HookStatus::cases())->value,
            'fields'      => [
                'conditions' => [
                    'required_login'      => $this->faker->boolean(),
                    'hook_download_type'  => $this->faker->randomElement(HookDownloadType::cases())->value,
                    'hook_download_count' => $this->faker->numberBetween(1, 10),
                ],
                'inputs' => [
                    'full_name' => [
                        'active'   => $this->faker->boolean(),
                        'required' => $this->faker->boolean(),
                    ],
                    'mobile' => [
                        'active'   => $this->faker->boolean(),
                        'required' => $this->faker->boolean(),
                    ],
                    'email' => [
                        'active'   => $this->faker->boolean(),
                        'required' => $this->faker->boolean(),
                    ],
                ],
            ],
        ];
    }
}
