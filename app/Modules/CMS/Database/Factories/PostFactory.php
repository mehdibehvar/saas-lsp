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

use App\Core\User\Entities\User;
use App\Modules\CMS\Entities\Post;
use App\Modules\CMS\Enums\PostStatus;
use App\Modules\CMS\Enums\PostType;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PostFactory extends Factory
{
    protected $model = Post::class;

    public function definition()
    {
        $faker_fa = \Faker\Factory::create('fa_IR');
        $name_en  = $this->faker->unique()->realText(random_int(30, 150));
        $name_fa  = $faker_fa->realText(random_int(30, 150));

        return [
            'slug'         => Str::slug($name_en),
            'type'         => $this->faker->randomElement(PostType::cases())->value,
            'title'        => $name_fa,
            'content'      => $faker_fa->realText(800),
            'status'       => $this->faker->randomElement(PostStatus::cases())->value,
            'note'         => $faker_fa->realText(100),
            'deadline'     => Carbon::now()->addDays(random_int(1, 10)),
            'creator_id'   => User::factory(),
            'author_id'    => User::factory(),
            'persona_ids'  => [],
            'published_at' => Carbon::now()->addDays(random_int(11, 16)),
        ];
    }
}
