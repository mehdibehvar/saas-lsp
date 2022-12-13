<?php

namespace Modules\CMS\Database\Seeders;

use Core\Comment\Entities\Comment;
use Core\Term\Entities\Term;
use Illuminate\Database\Seeder;

class PostTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        foreach (range(1, rand(50, 150)) as $i)
            \Modules\CMS\Entities\Post::factory()
                ->has(Comment::factory()->count(rand(1, 5)))
                ->has(Term::factory()->count(rand(1, 5)))
                ->create();
    }
}
