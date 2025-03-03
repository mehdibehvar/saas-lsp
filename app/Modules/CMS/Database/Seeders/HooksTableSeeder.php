<?php

namespace App\Modules\CMS\Database\Seeders;

use App\Core\Persona\Entities\Persona;
use App\Core\Term\Entities\Term;
use App\Core\Term\Enums\TermType;
use App\Modules\CMS\Entities\Hook;
use Illuminate\Database\Seeder;

class HooksTableSeeder extends Seeder
{
    public function run()
    {
        $persona_id = Persona::query()->pluck('id')->random();
        $categories = Term::query()->where('type', '=', TermType::Category->value)
            ->pluck('id')->toArray();
        $tags = Term::query()->where('type', '=', TermType::Tag->value)
            ->pluck('id')->toArray();

        collect(range(0, 5))->each(function ($i) use ($persona_id, $categories, $tags) {
            $hook = Hook::factory()
                ->create([
                    'persona_id' => $persona_id
                ]);

            CMSDatabaseSeeder::syncTerms($hook, $categories, $tags);
        });
    }
}
