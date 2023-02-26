<?php

namespace App\Core\Comment\Database\Factories;

use App\Core\Comment\Entities\Comment;
use App\Core\Comment\Enums\CommentStatus;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Modules\CMS\Entities\Post;

class CommentFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Comment::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $faker_fa = \Faker\Factory::create('fa_IR');
        $user = User::inRandomOrder()->first();
        $post = Post::inRandomOrder()->first();
        return [
            'entity_id' => $post->id,
            'entity_type' => Post::class,
            'author_id' => $user->id ?? null,
            'author_email' => $user->email ?? $this->faker->email,
            'author_name' => $user->name ?? $faker_fa->name,
            'content' => $faker_fa->realText,
            'meta' => json_encode([]),
            'status' => $this->faker->randomElement(CommentStatus::cases())->value,
            'parent_id' => null,
            'ip' => $this->faker->ipv4(),
        ];
    }
}

