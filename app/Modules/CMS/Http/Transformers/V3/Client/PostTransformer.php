<?php

namespace App\Modules\CMS\Http\Transformers\V3\Client;

use App\Core\Comment\Http\Transformers\V3\Client\CommentTransformer;
use App\Core\Term\Http\Transformers\V3\Client\TermTransformer;
use App\Core\User\Http\Transformers\V3\Client\SafeUserTransformer;
use App\Modules\CMS\Entities\Post;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;

class PostTransformer extends BaseTransformer
{
    protected array $additionalFields = [
        'views',
    ];

    protected array $availableIncludes = [
        'comments',
        'approved_comments',
    ];

    protected array $defaultIncludes = [
        'user',
        'main_category',
        'categories',
        'tags'
    ];

    public function includeUser(Post $post): Item
    {
        $user = $post->user;
        return $this->item($user, new SafeUserTransformer($this->request), 'user');
    }

    public function includeCategories(Post $post): Collection
    {
        $categories = $post->categories;

        return $this->collection($categories, new TermTransformer($this->request), 'categories');
    }

    public function includeMainCategory(Post $post)
    {
        $category = $post->mainCategory()->first();
        return is_null($category)
            ? $this->null() :
            $this->item($category, new TermTransformer($this->request), 'mainCategory');
    }

    public function includeTags(Post $post): Collection
    {
        $tags = $post->tags;

        return $this->collection($tags, new TermTransformer($this->request), 'tags');
    }

    public function includeComments(Post $post): Collection
    {
        $comments = $post->comments;
        return $this->collection($comments, new CommentTransformer($this->request), 'comments');
    }

    public function includeApprovedComments(Post $post): Collection
    {
        $comments = $post->approvedComments;
        return $this->collection($comments, new CommentTransformer($this->request), 'approvedComments');
    }

    public function addViews(Post $post)
    {
        return $post->views;
    }
}
