<?php

namespace App\Modules\Accounting\Repositories;

use App\Modules\Accounting\Entities\AccountingAccount;
use Prettus\Repository\Eloquent\BaseRepository;

class AccountingAccountRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'code' => 'like',
		'type' => 'in',
		'title' => 'like',
		'editable' => 'like',
	];

    public function model()
    {
        return AccountingAccount::class;
    }
}
