<?php

namespace App\Modules\CMS\Database\Seeders;

use App\Core\Comment\Entities\Comment;
use App\Core\Term\Entities\Term;
use App\Core\User\Entities\User;
use App\Modules\CMS\Entities\Post;
use Illuminate\Database\Seeder;

class PostTableSeeder extends Seeder
{
    public function run()
    {
        foreach (range(1, rand(10, 20)) as $i) {
            $post = Post::factory()
                ->set('author_id', User::query()->inRandomOrder()->first()->getKey())
                ->create();

            $user = User::query()->inRandomOrder()->first();
            Comment::factory()
                ->set('entity_id', $post->getKey())
                ->set('author_id', $user->getKey())
                ->set('author_email', $user->email)
                ->set('author_name', $user->display_name)
                ->count(rand(1, 5))
                ->create();

            $categories = (Term::factory()->count(rand(2, 5))->create(['type' => 'category', 'module'=>'cms']))->toArray();
            $tags = (Term::factory()->count(rand(2, 5))->create(['type' => 'tag', 'module'=>'cms']))->toArray();
            $terms = array_merge($categories, $tags);

            $syncTerms = null;
            foreach ($terms as $key => $term) {
                $syncTerms[] = [
                    'term_id' => $term['id'],
                    'term_type' => $term['type'],
                    'is_main' => $key == 0
                ];
            }

            $post->terms()->sync($syncTerms);
        }
    }
}
