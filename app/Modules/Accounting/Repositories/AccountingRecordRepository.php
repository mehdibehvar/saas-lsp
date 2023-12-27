<?php

namespace App\Modules\Accounting\Repositories;

use App\Modules\Accounting\Entities\AccountingRecord;
use Prettus\Repository\Eloquent\BaseRepository;

class AccountingRecordRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'document_id' => '=',
		'creditor_amount' => '=',
		'debtor_amount' => '=',
		'row_order' => 'like',
	];

    public function model()
    {
        return AccountingRecord::class;
    }
}
