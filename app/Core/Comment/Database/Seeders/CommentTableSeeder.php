<?php

namespace App\Core\Comment\Database\Seeders;

use App\Core\Comment\Entities\Comment;
use App\Core\User\Database\Seeders\SevenGuysSeeder;
use App\Modules\CMS\Entities\Post;
use Illuminate\Database\Seeder;

class CommentTableSeeder extends Seeder
{
    public function run()
    {
        $posts = Post::query()->pluck('id');
        $users = SevenGuysSeeder::getRandomUser(5);

        $posts->each(function ($postId) use ($users) {
            $user = $users->random();
            Comment::factory()
                ->create([
                    'entity_type' => 'cms_posts',
                    'entity_id' => $postId,
                    'author_id' => $user->id,
                    'author_email' => $user->email,
                    'author_name' => $user->display_name,
                ]);
        });
    }
}
