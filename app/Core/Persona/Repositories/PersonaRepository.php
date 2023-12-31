<?php

namespace App\Core\Persona\Repositories;

use App\Core\Persona\Entities\Persona;
use Prettus\Repository\Eloquent\BaseRepository;

class PersonaRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'name' => 'like',
		'description' => 'like',
		'is_active' => 'like',
	];

    public function model()
    {
        return Persona::class;
    }
}
