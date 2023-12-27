<?php

namespace App\Modules\Accounting\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\Accounting\Entities\AccountingRecord;
use App\Core\User\Http\Transformers\V3\Client\UserTransformer;
use App\Modules\Accounting\Http\Transformers\V3\Client\AccountingDocumentTransformer;
use App\Modules\Accounting\Http\Transformers\V3\Client\AccountingAccountTransformer;
use App\Modules\Accounting\Http\Transformers\V3\Client\AccountingRecordTransformer;

class AccountingRecordTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'user',
		'document',
		'account',
		'entity',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'document_id',
		'creditor_amount',
		'debtor_amount',
		'row_order',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'document_id',
		'creditor_amount',
		'debtor_amount',
		'row_order',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'document_id',
		'creditor_amount',
		'debtor_amount',
		'row_order',
	];*/

    public function includeUser(AccountingRecord $accountingRecord): Item
    {
        $user = $accountingRecord->user;

        return $this->item($user, new UserTransformer($this->request), 'user');
    }
    public function includeDocument(AccountingRecord $accountingRecord): Item
    {
        $document = $accountingRecord->document;

        return $this->item($document, new AccountingDocumentTransformer($this->request), 'document');
    }
    public function includeAccount(AccountingRecord $accountingRecord): Item
    {
        $account = $accountingRecord->account;

        return $this->item($account, new AccountingAccountTransformer($this->request), 'account');
    }
    public function includeEntity(AccountingRecord $accountingRecord): Item
    {
        $entity = $accountingRecord->entity;

        return $this->item($entity, new AccountingRecordTransformer($this->request), 'entity');
    }

}
