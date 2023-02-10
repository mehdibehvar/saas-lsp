<?php

namespace App\Core\Database\Seeders;

use Illuminate\Database\Seeder;

class TermTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \Core\Term\Entities\Term::factory(3)->create();

        foreach (range(0, 4) as $i) {
            $term = \Core\Term\Entities\Term::factory()->create();
            \Core\Term\Entities\Term::factory(rand(2, 10))->create(['parent_id' => $term->id, 'type' => $term->type]);
        }
    }
}
