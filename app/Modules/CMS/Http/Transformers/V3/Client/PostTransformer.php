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

use App\Core\Term\Http\Transformers\V3\Client\TermTransformer;
use App\Core\User\Http\Transformers\V3\Client\SafeUserTransformer;
use App\Modules\CMS\Entities\Post;
use App\Modules\CMS\Repositories\PostRepository;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;

class PostTransformer extends BaseTransformer
{
    protected array $additionalFields = [
        'icon',
        'views',
        'related_posts'
    ];
    protected array $defaultIncludes = [
        'author',
    ];
    protected array $availableIncludes = [
        'user',
        'mainCategory',
        'categories',
        'tags',
    ];

    protected array $hiddenFieldsInTransformMany = [
        'description',
        'body',
        'article',
    ];

    /**
     * @deprecated TODO: use author instead then remove this
     * @see PostTransformer::includeAuthor()
     */
    public function includeUser(Post $post): Item
    {
        $user = $post->user;

        return $this->item($user, new SafeUserTransformer($this->request), 'user');
    }

    /**
     * Include post author.
     *
     * @author Behnam Moradi
     */
    public function includeAuthor(Post $post): Item
    {
        $author = $post->author;

        return $this->item($author, new SafeUserTransformer($this->request), 'author');
    }

    public function includeCategories(Post $post): Collection
    {
        $categories = $post->categories;

        return $this->collection($categories, new TermTransformer($this->request), 'categories');
    }

    public function includeMainCategory(Post $post)
    {
        $category = $post->mainCategory;

        return null === $category
            ? $this->null() :
            $this->item($category, new TermTransformer($this->request), 'mainCategory');
    }

    public function includeTags(Post $post): Collection
    {
        $tags = $post->tags;

        return $this->collection($tags, new TermTransformer($this->request), 'tags');
    }

    public function addViews(Post $post)
    {
        return $post->views;
    }

    /**
     * Get related posts based on categories and tags.
     *
     * @return Collection
     *
     * @author Behnam Moradi
     */
    public function addRelatedPosts(Post $post)
    {
        $repository = app(PostRepository::class);

        return $repository->getRelatedPosts($post);
    }

    /**
     *  Get the icon class name based on post type.
     *
     * @param Post $post
     * @return string
     *
     * @author Mohammadrasoul Asghari
     */
    public function addIcon(Post $post): string
    {
      return $post->type->icon();
    }
}
