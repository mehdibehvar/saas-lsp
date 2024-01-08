<?php

namespace App\Core\Bank\Repositories;

use App\Core\Bank\Entities\BankAccount;
use App\Repositories\BaseRepository;

class BankAccountRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'user_id' => '=',
	];

    public function model()
    {
        return BankAccount::class;
    }
}
