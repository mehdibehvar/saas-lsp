<?php

namespace App\Core\User\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\User\Entities\UserSetting;
use App\Core\User\Http\Transformers\V3\Client\UserTransformer;

class UserSettingTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'user',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'user_id',
		'meta_key',
		'meta_value',
		'type',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'user_id',
		'meta_key',
		'meta_value',
		'type',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'user_id',
		'meta_key',
		'meta_value',
		'type',
	];*/

    public function includeUser(UserSetting $userSetting): Item
    {
        $user = $userSetting->user;

        return $this->item($user, new UserTransformer($this->request), 'user');
    }

}
