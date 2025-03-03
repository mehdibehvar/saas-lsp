<?php

namespace App\Core\Comment\Http\Transformers\V3\Admin;

use App\Core\Media\Http\Transformers\V3\Admin\MediaTransformer;
use App\Transformers\BaseTransformer;
use Illuminate\Http\Request;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\Comment\Entities\Comment;
use App\Core\User\Http\Transformers\V3\Admin\UserTransformer;

class CommentTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'commentable',
		'user',
		'media',
	];

    protected array $hiddenFieldsInTransformMany = [];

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

    public function includeMedia(Comment $comment): Collection
    {
        $media = $comment->media;

        return $this->collection($media, new MediaTransformer($this->request), 'media');
    }
}
