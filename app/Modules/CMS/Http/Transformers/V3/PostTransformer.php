<?php

namespace App\Modules\CMS\Http\Transformers\V3;

use App\Core\Comment\Http\Transformers\CommentTransformer;
use App\Core\Term\Http\Transformers\V3\TermTransformer;
use App\Core\User\Http\Transformers\V3\UserTransformer;
use App\Modules\CMS\Entities\Post;
use App\Transformers\BaseTransformer;
use App\Transformers\DateTimeTransformer;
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
        return $this->item($user, new UserTransformer($this->request));
    }

    public function includeCategories(Post $post): Collection
    {
        $categories = $post->categories;

        return $this->collection($categories, new TermTransformer($this->request));
    }

    public function includeMainCategory(Post $post)
    {
        $category = $post->mainCategory()->first();
        return is_null($category)
            ? $this->null():
            $this->item($category, new TermTransformer($this->request));
    }

    public function includeTags(Post $post): Collection
    {
        $tags = $post->tags;

        return $this->collection($tags, new TermTransformer($this->request));
    }

    public function includeComments(Post $post): Collection
    {
        $comments = $post->comments;
        return $this->collection($comments, new CommentTransformer($this->request));
    }

    public function includeApprovedComments(Post $post): Collection
    {
        $comments = $post->approvedComments;
        return $this->collection($comments, new CommentTransformer($this->request));
    }

    public function addViews(Post $post)
    {
        return $post->views;
    }
}
