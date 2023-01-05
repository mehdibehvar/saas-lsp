<?php

namespace Modules\CMS\Database\Seeders;

use Core\Comment\Entities\Comment;
use Core\Term\Entities\Term;
use Illuminate\Database\Seeder;
use Modules\CMS\Entities\Post;

class PostTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        foreach (range(1, rand(50, 150)) as $i) {
            $post = \Modules\CMS\Entities\Post::factory()
                ->has(Comment::factory()->count(rand(1, 5)))
                ->create();
            $categories = (Term::factory()->count(rand(2, 5))->create(['type' => 'category']))->toArray();
            $tags = (Term::factory()->count(rand(2, 5))->create(['type' => 'tag']))->toArray();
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
