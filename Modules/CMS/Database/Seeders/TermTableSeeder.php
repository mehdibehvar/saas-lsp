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

        for ($i = 1; $i <= rand(2, 5); $i++) {
            $term = \Modules\CMS\Entities\Term::factory()->create();
            \Modules\CMS\Entities\Term::factory(rand(2, 10))->create(['parent' => $term->id, 'type' => $term->type]);
        }
    }
}
