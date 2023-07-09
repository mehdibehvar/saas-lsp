<?php

namespace App\Core\Comment\Database\Factories;

use App\Core\Comment\Entities\Comment;
use App\Core\Comment\Enums\CommentStatus;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Modules\CMS\Entities\Post;

class CommentFactory extends Factory
{
    protected $model = Comment::class;

    public function definition()
    {
        $faker_fa = \Faker\Factory::create('fa_IR');

        return [
            'entity_id' => 0,
            'entity_type' => 'cms_posts',
            'author_id' => 0,
            'author_email' => $this->faker->email,
            'author_name' => $faker_fa->name,
            'content' => $faker_fa->realText,
            'meta' => json_encode([]),
            'status' => $this->faker->randomElement(CommentStatus::cases())->value,
            'parent_id' => null,
            'ip' => $this->faker->ipv4(),
        ];
    }
}

