<?php

namespace App\Modules\CMS\Database\Seeders;

ini_set('memory_limit', '-1');

use App\Core\Term\Enums\TermType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class CMSDatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            PostTableSeeder::class,
            HooksTableSeeder::class,
        ]);
    }

    public static function syncTerms(Model $entity, array $categories, array $tags)
    {
        $terms = [];
        $postCats = Arr::random($categories, rand(1, 3));
        foreach ($postCats as $id) {
            $terms[] = [
                'term_id' => $id,
                'term_type' => TermType::Category->value,
                'is_main' => rand(0, 1)
            ];
        }

        $postTags = Arr::random($tags, rand(1, 3));
        foreach ($postTags as $id) {
            $terms[] = [
                'term_id' => $id,
                'term_type' => TermType::Tag->value,
                'is_main' => 0
            ];
        }

        $entity->terms()->sync($terms);
    }
}
