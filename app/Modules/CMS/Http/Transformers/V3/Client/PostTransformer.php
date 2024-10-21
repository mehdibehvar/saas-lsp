<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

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
        'tags',
    ];

    protected array $hiddenFieldsInTransformMany = [
        'description',
        'body',
        'article',
    ];

    public function includeUser(Post $post): Item
    {
        $user = $post->user;

        return $this->item($user, new SafeUserTransformer($this->request), 'user');
    }

    public function includeCategories(Post $post): Collection
    {
        $categories = $post->relationLoaded('categories') ? $post->categories : $post->categories()->get();

        return $this->collection($categories, new TermTransformer($this->request), 'categories');
    }

    public function includeMainCategory(Post $post)
    {
        $category = $post->relationLoaded('mainCategory') ? $post->mainCategory : $post->mainCategory()->first();

        return null === $category
            ? $this->null() :
            $this->item($category, new TermTransformer($this->request), 'mainCategory');
    }

    public function includeTags(Post $post): Collection
    {
        $tags = $post->relationLoaded('tags') ? $post->tags : $post->tags()->get();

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
