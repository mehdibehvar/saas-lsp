<?php

namespace App\Modules\CMS\Database\Seeders;

use App\Core\Comment\Entities\Comment;
use App\Core\Persona\Entities\Persona;
use App\Core\Term\Entities\Term;
use App\Core\User\Entities\User;
use App\Modules\CMS\Entities\CMSHooks;
use App\Modules\CMS\Entities\Post;
use Illuminate\Database\Seeder;

class CMSHooksTableSeeder extends Seeder
{
    public function run()
    {
        $persona_ids = Persona::take(4)->pluck('id') ?? Persona::factory()->count(4)->create()->pluck('id');
        foreach (range(1, rand(4, 7)) as $i) {
            $hooks = CMSHooks::factory()
                ->set('persona_ids', json_encode($persona_ids->take(rand(1, 4))->toArray()))
                ->create();


            $categories = (Term::where(['type' => 'category', 'module' => 'cms'])->get())->toArray();
            $tags = (Term::where(['type' => 'tag', 'module' => 'cms'])->get())->toArray();
            $terms = array_merge($categories, $tags);

            $syncTerms = null;
            foreach ($terms as $key => $term) {
                $syncTerms[] = [
                    'term_id' => $term['id'],
                    'term_type' => $term['type'],
                    'is_main' => $key == 0
                ];
            }

            $hooks->terms()->sync($syncTerms);
        }
    }

    private function getPersonaIds(int $count): string
    {
        $persona_ids = Persona::take(rand(1, $count))->pluck('id') ?? Persona::factory()->count($count)->create()->pluck('id');
        return json_encode($persona_ids->toArray());
    }
}
