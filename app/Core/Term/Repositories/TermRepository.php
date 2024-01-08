<?php

namespace App\Core\Term\Repositories;

use App\Core\Term\Entities\Term;
use App\Core\Term\Enums\TermType;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Model;

class TermRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'type' => 'in',
		'slug' => 'like',
		'name_en' => 'like',
		'name_fa' => 'like',
		'module' => 'in',
		'created_at' => 'like',
		'updated_at' => 'like',
	];

    public function model()
    {
        return Term::class;
    }

    public function syncTerms(Model $targetModel, array $tags, array $categories, int $mainCategory = null)
    {
        $terms = [];

        foreach ($categories as $categoryId){
            $terms[] = [
                'term_id'   => $categoryId,
                'term_type' => TermType::Category->value,
                'is_main'   => $mainCategory === $categoryId,
            ];
        }

        foreach ($tags as $tagId){
            $terms[] = [
                'term_id'   => $tagId,
                'term_type' => TermType::Tag->value,
            ];
        }

        return $targetModel->terms()->sync($terms);
    }
}
