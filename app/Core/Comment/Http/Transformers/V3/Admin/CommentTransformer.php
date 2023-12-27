<?php

namespace App\Core\Comment\Http\Transformers\V3\Admin;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\Comment\Entities\Comment;
use App\Core\Comment\Http\Transformers\V3\Admin\CommentTransformer;
use App\Core\User\Http\Transformers\V3\Admin\UserTransformer;

class CommentTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'commentable',
		'user',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'entity_id',
		'entity_type',
		'author_email',
		'author_name',
		'content',
		'status',
		'created_at',
		'updated_at',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'entity_id',
		'entity_type',
		'author_email',
		'author_name',
		'content',
		'status',
		'created_at',
		'updated_at',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'entity_id',
		'entity_type',
		'author_email',
		'author_name',
		'content',
		'status',
		'created_at',
		'updated_at',
	];*/

    public function includeCommentable(Comment $comment): Item
    {
        $commentable = $comment->commentable;

        return $this->item($commentable, new CommentTransformer($this->request), 'commentable');
    }
    public function includeUser(Comment $comment): Item
    {
        $user = $comment->user;

        return $this->item($user, new UserTransformer($this->request), 'user');
    }

}
