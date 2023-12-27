<?php

namespace App\Core\Authentication\Repositories;

use App\Core\Authentication\Entities\TemporaryCode;
use Prettus\Repository\Eloquent\BaseRepository;

class TemporaryCodeRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'code' => 'like',
		'type' => 'in',
		'value' => 'like',
		'expires_at' => 'like',
	];

    public function model()
    {
        return TemporaryCode::class;
    }
}
