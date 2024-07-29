<?php

namespace App\Modules\CMS\Http\Transformers\V3\Admin;

use App\Core\Media\Http\Transformers\V3\Admin\MediaTransformer;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\CMS\Entities\Post;
use App\Core\Term\Http\Transformers\V3\Admin\TermTransformer;
use App\Core\Comment\Http\Transformers\V3\Admin\CommentTransformer;
use App\Core\User\Http\Transformers\V3\Admin\UserTransformer;
use App\Core\Attachment\Http\Transformers\V3\Admin\AttachmentTransformer;

class PostTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'terms',
		'categories',
		'tags',
		'mainCategories',
		'mainCategory',
		'comments',
		'approvedComments',
		'user',
		'attachments',
        'media',
		'reactions',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'slug',
		'type',
		'creator_id',
		'author_id',
		'title',
		'status',
		'created_at',
		'updated_at',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'slug',
		'type',
		'creator_id',
		'author_id',
		'title',
		'status',
		'created_at',
		'updated_at',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'slug',
		'type',
		'creator_id',
		'author_id',
		'title',
		'status',
		'created_at',
		'updated_at',
	];*/

    public function includeTerms(Post $post): Collection
    {
        $terms = $post->terms;

        return $this->collection($terms, new TermTransformer($this->request), 'terms');
    }

    public function includeCategories(Post $post): Collection
    {
        $categories = $post->categories;

        return $this->collection($categories, new TermTransformer($this->request), 'categories');
    }

    public function includeTags(Post $post): Collection
    {
        $tags = $post->tags;

        return $this->collection($tags, new TermTransformer($this->request), 'tags');
    }

    public function includeMainCategories(Post $post): Collection
    {
        $mainCategories = $post->mainCategories;

        return $this->collection($mainCategories, new TermTransformer($this->request), 'mainCategories');
    }

    public function includeMainCategory(Post $post): Collection
    {
        $mainCategory = $post->mainCategory;

        return $this->collection($mainCategory, new TermTransformer($this->request), 'mainCategory');
    }

    public function includeComments(Post $post): Collection
    {
        $comments = $post->comments;

        return $this->collection($comments, new CommentTransformer($this->request), 'comments');
    }

    public function includeApprovedComments(Post $post): Collection
    {
        $approvedComments = $post->approvedComments;

        return $this->collection($approvedComments, new CommentTransformer($this->request), 'approvedComments');
    }

    public function includeUser(Post $post): Item
    {
        $user = $post->user;

        return $this->item($user, new UserTransformer($this->request), 'user');
    }

    public function includeAttachments(Post $post): Collection
    {
        $attachments = $post->attachments;

        return $this->collection($attachments, new AttachmentTransformer($this->request), 'attachments');
    }

    public function includeMedia(Post $post): Collection
    {
        $media = $post->media;

        return $this->collection($media, new MediaTransformer($this->request), 'media');
    }

//    public function includeReactions(Post $post): Collection
//    {
//        $reactions = $post->reactions;
//
//        return $this->collection($reactions, new ReactionTransformer($this->request), 'reactions');
//    }

}
