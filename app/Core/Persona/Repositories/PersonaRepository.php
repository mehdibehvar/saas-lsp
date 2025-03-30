<?php

namespace App\Core\Persona\Repositories;

use App\Core\Persona\Entities\Persona;
use App\Repositories\BaseRepository;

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

    public function isActive(): static
    {
        return $this->where('is_active', 1);
    }
}
