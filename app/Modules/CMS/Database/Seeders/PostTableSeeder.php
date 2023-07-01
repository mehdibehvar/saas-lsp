<?php

namespace App\Modules\CMS\Database\Seeders;

use App\Core\Term\Entities\Term;
use App\Core\Term\Enums\TermType;
use App\Core\User\Database\Seeders\SevenGuysSeeder;
use App\Core\User\Entities\User;
use App\Modules\CMS\Entities\Post;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class PostTableSeeder extends Seeder
{
    public function run()
    {
        $usersIds = SevenGuysSeeder::getRandomUserId(5)->toArray();
        $categories = Term::query()->where('type', '=', TermType::Category->value)
            ->pluck('id')->toArray();
        $tags = Term::query()->where('type', '=', TermType::Tag->value)
            ->pluck('id')->toArray();

        collect(range(0, 10))->each(function ($i) use ($categories, $tags, $usersIds) {
            $post = Post::factory()
                ->create([
                    'author_id' => Arr::random($usersIds),
                    'creator_id' => Arr::random($usersIds),
                ]);

            CMSDatabaseSeeder::syncTerms($post, $categories, $tags);
        });
    }
}
