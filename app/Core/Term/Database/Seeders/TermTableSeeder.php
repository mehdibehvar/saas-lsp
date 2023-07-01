<?php

namespace App\Core\Term\Database\Seeders;

use App\Core\Term\Entities\Term;
use App\Core\Term\Enums\TermType;
use Illuminate\Database\Seeder;

class TermTableSeeder extends Seeder
{
    public function run()
    {
        $cats = Term::factory(5)->create(['type' => TermType::Category->value]);
        $tags = Term::factory(5)->create(['type' => TermType::Tag->value]);
        $terms = $tags->merge($cats);
        $terms = $terms->take(4)->pluck('type', 'id');

        $terms->each(fn($type, $id) => Term::factory()
            ->create(['parent_id' => $id, 'type' => $type]));
    }
}
