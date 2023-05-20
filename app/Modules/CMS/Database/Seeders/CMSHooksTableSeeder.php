<?php

namespace App\Modules\CMS\Database\Seeders;

use App\Core\Comment\Entities\Comment;
use App\Core\Term\Entities\Term;
use App\Core\User\Entities\User;
use App\Modules\CMS\Entities\CMSHooks;
use App\Modules\CMS\Entities\Post;
use Illuminate\Database\Seeder;

class CMSHooksTableSeeder extends Seeder
{
    public function run()
    {
        foreach (range(1, rand(10, 20)) as $i) {
            $hooks = CMSHooks::factory()->create();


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
}
