<?php

namespace App\Modules\CMS\Database\factories;

use App\Modules\CMS\Entities\Post;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Modules\CMS\Enums\PostStatus;
use App\Modules\CMS\Enums\PostType;
use App\Core\User\Entities\User;

class PostFactory extends Factory
{
    protected $model = Post::class;

    public function definition()
    {
        $faker_fa = \Faker\Factory::create('fa_IR');
        $name_en = $this->faker->unique()->realText(rand(30, 150));
        $name_fa = $faker_fa->realText(rand(30, 150));

        return [
            'slug' => Str::slug($name_en),
            'type' => $this->faker->randomElement(PostType::cases())->value,
            'author_id' => 1,
            'creator_id' => 1,
            'title' => $name_fa,
            'content' => $faker_fa->realText(800),
            'thumbnail' => null,
            'seo' => json_encode([]),
            'media' => json_encode([]),
            'meta' => json_encode([]),
            'properties' => json_encode([]),
            'status' => $this->faker->randomElement(PostStatus::cases())->value,
            'note' => $faker_fa->realText(100),
            'deadline' => Carbon::now()->addDays(1, 10),
            'persona_ids' => json_encode([]),
            'published_at' => Carbon::now()->addDays(rand(11, 16)),
        ];
    }
}

