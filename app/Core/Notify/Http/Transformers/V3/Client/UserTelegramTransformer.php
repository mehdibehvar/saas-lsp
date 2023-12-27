<?php

namespace App\Core\Notify\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\Notify\Entities\UserTelegram;
use App\Core\User\Http\Transformers\V3\Client\UserTransformer;

class UserTelegramTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'user',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'chat_id',
		'mobile',
		'username',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'chat_id',
		'mobile',
		'username',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'chat_id',
		'mobile',
		'username',
	];*/

    public function includeUser(UserTelegram $userTelegram): Item
    {
        $user = $userTelegram->user;

        return $this->item($user, new UserTransformer($this->request), 'user');
    }

}
