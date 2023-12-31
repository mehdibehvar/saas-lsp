<?php

namespace App\Core\Bank\Repositories;

use App\Core\Bank\Entities\BankAccount;
use Prettus\Repository\Eloquent\BaseRepository;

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
