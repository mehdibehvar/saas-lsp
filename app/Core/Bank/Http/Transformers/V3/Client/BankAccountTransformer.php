<?php

namespace App\Core\Bank\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\Bank\Entities\BankAccount;
use App\Core\Bank\Http\Transformers\V3\Client\BankTransformer;
use App\Core\Location\Http\Transformers\V3\Client\CountryTransformer;
use App\Core\User\Http\Transformers\V3\Client\SafeUserTransformer;

class BankAccountTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'bank',
		'country',
		'user',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'user_id',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'user_id',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'user_id',
	];*/

    public function includeBank(BankAccount $bankAccount): Item
    {
        $bank = $bankAccount->bank;

        return $this->item($bank, new BankTransformer($this->request), 'bank');
    }

    public function includeCountry(BankAccount $bankAccount): Item
    {
        $country = $bankAccount->country;

        return $this->item($country, new CountryTransformer($this->request), 'country');
    }

    public function includeUser(BankAccount $bankAccount): Item
    {
        $user = $bankAccou($user, new SafeUserTransformer(

        return $this->item($user, new UserTransformer($this->request), 'user');
    }

}
