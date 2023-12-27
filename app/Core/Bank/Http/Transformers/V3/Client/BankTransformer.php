<?php

namespace App\Core\Bank\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\Bank\Entities\Bank;
use App\Core\Bank\Http\Transformers\V3\Client\BankAccountTransformer;

class BankTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'accounts',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
	];*/

    public function includeAccounts(Bank $bank): Collection
    {
        $accounts = $bank->accounts;

        return $this->collection($accounts, new BankAccountTransformer($this->request), 'accounts');
    }

}
