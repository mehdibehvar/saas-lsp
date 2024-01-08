<?php

namespace App\Core\Bank\Repositories;

use App\Core\Bank\Entities\Bank;
use App\Repositories\BaseRepository;

class BankRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
	];

    public function model()
    {
        return Bank::class;
    }
}
