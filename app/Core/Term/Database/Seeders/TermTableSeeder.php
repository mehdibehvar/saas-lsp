<?php

namespace App\Core\Term\Database\Seeders;

use App\Core\Term\Entities\Term;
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
        Term::factory(3)->create();

        foreach (range(0, 4) as $i) {
            $term = Term::factory()->create();
            Term::factory(rand(2, 10))->create(['parent_id' => $term->id, 'type' => $term->type]);
        }
    }
}
