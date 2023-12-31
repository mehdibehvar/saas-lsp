<?php

namespace App\Core\Authentication\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\Authentication\Entities\TemporaryCode;
use App\Core\User\Http\Transformers\V3\Client\UserTransformer;

class TemporaryCodeTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'user',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'code',
		'type',
		'value',
		'expires_at',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'code',
		'type',
		'value',
		'expires_at',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'code',
		'type',
		'value',
		'expires_at',
	];*/

    public function includeUser(TemporaryCode $temporaryCode): Item
    {
        $user = $temporaryCode->user;

        return $this->item($user, new UserTransformer($this->request), 'user');
    }

}
