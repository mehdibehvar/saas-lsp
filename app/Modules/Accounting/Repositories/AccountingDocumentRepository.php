<?php

namespace App\Modules\Accounting\Repositories;

use App\Modules\Accounting\Entities\AccountingDocument;
use Prettus\Repository\Eloquent\BaseRepository;

class AccountingDocumentRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'doc_id' => '=',
		'type' => 'in',
		'is_temporary' => 'like',
	];

    public function model()
    {
        return AccountingDocument::class;
    }
}
