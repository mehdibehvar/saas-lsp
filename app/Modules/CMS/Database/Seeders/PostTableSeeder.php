<?php

namespace Modules\CMS\Database\Seeders;

use Core\Comment\Entities\Comment;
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
        \Modules\CMS\Entities\Post::factory(rand(50, 150))->has(Comment::factory()->count(rand(1, 5)))->create();
    }
}
