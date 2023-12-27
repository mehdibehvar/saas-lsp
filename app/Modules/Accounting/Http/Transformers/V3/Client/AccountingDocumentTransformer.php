<?php

namespace App\Modules\Accounting\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\Accounting\Entities\AccountingDocument;
use App\Modules\SalesFlow\Payment\Http\Transformers\V3\Client\PaymentTransformer;
use App\Modules\Accounting\Http\Transformers\V3\Client\AccountingDocumentTransformer;
use App\Modules\Accounting\Http\Transformers\V3\Client\AccountingRecordTransformer;
use App\Core\User\Http\Transformers\V3\Client\UserTransformer;

class AccountingDocumentTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'payment',
		'parent',
		'children',
		'records',
		'user',
		'creator',
		'entity',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'doc_id',
		'type',
		'is_temporary',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'doc_id',
		'type',
		'is_temporary',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'doc_id',
		'type',
		'is_temporary',
	];*/

    public function includePayment(AccountingDocument $accountingDocument): Item
    {
        $payment = $accountingDocument->payment;

        return $this->item($payment, new PaymentTransformer($this->request), 'payment');
    }
    public function includeParent(AccountingDocument $accountingDocument): Item
    {
        $parent = $accountingDocument->parent;

        return $this->item($parent, new AccountingDocumentTransformer($this->request), 'parent');
    }
    public function includeChildren(AccountingDocument $accountingDocument): Collection
    {
        $children = $accountingDocument->children;

        return $this->collection($children, new AccountingDocumentTransformer($this->request), 'children');
    }
    public function includeRecords(AccountingDocument $accountingDocument): Collection
    {
        $records = $accountingDocument->records;

        return $this->collection($records, new AccountingRecordTransformer($this->request), 'records');
    }
    public function includeUser(AccountingDocument $accountingDocument): Item
    {
        $user = $accountingDocument->user;

        return $this->item($user, new UserTransformer($this->request), 'user');
    }
    public function includeCreator(AccountingDocument $accountingDocument): Item
    {
        $creator = $accountingDocument->creator;

        return $this->item($creator, new UserTransformer($this->request), 'creator');
    }
    public function includeEntity(AccountingDocument $accountingDocument): Item
    {
        $entity = $accountingDocument->entity;

        return $this->item($entity, new AccountingDocumentTransformer($this->request), 'entity');
    }

}
