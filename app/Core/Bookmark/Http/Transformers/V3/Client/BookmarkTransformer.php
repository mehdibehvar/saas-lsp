<?php

namespace App\Core\Bookmark\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\Bookmark\Entities\Bookmark;
use App\Core\User\Http\Transformers\V3\Client\UserTransformer;
use App\Core\Bookmark\Http\Transformers\V3\Client\BookmarkTransformer;

class BookmarkTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'user',
		'entity',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'user_id',
		'entity_type',
		'entity_id',
		'ip',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'user_id',
		'entity_type',
		'entity_id',
		'ip',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'user_id',
		'entity_type',
		'entity_id',
		'ip',
	];*/

    public function includeUser(Bookmark $bookmark): Item
    {
        $user = $bookmark->user;

        return $this->item($user, new UserTransformer($this->request), 'user');
    }
    public function includeEntity(Bookmark $bookmark): Item
    {
        $entity = $bookmark->entity;

        return $this->item($entity, new BookmarkTransformer($this->request), 'entity');
    }

}
