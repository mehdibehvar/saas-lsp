<?php

namespace Modules\CMS\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;

class TermTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \Modules\CMS\Entities\Term::factory(3)->create();

        foreach (range(0, 4) as $i) {
            $term = \Modules\CMS\Entities\Term::factory()->create();
            \Modules\CMS\Entities\Term::factory(rand(2, 10))->create(['parent_id' => $term->id, 'type' => $term->type]);
        }
    }
}
