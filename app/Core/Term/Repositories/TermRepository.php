<?php

namespace App\Core\Term\Repositories;

use App\Core\Term\Entities\Term;
use Prettus\Repository\Eloquent\BaseRepository;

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
}
