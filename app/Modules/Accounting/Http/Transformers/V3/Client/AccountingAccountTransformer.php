<?php

namespace App\Modules\Accounting\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\Accounting\Entities\AccountingAccount;
use App\Core\User\Http\Transformers\V3\Client\UserTransformer;
use App\Modules\Accounting\Http\Transformers\V3\Client\AccountingAccountTransformer;

class AccountingAccountTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'creator',
		'parent',
		'children',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'code',
		'type',
		'title',
		'editable',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'code',
		'type',
		'title',
		'editable',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'code',
		'type',
		'title',
		'editable',
	];*/

    public function includeCreator(AccountingAccount $accountingAccount): Item
    {
        $creator = $accountingAccount->creator;

        return $this->item($creator, new UserTransformer($this->request), 'creator');
    }
    public function includeParent(AccountingAccount $accountingAccount): Item
    {
        $parent = $accountingAccount->parent;

        return $this->item($parent, new AccountingAccountTransformer($this->request), 'parent');
    }
    public function includeChildren(AccountingAccount $accountingAccount): Collection
    {
        $children = $accountingAccount->children;

        return $this->collection($children, new AccountingAccountTransformer($this->request), 'children');
    }

}
