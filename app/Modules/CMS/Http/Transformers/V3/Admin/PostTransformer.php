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

namespace App\Modules\CMS\Http\Transformers\V3\Admin;

use App\Core\Comment\Http\Transformers\V3\Admin\CommentTransformer;
use App\Core\Media\Http\Transformers\V3\Admin\MediaTransformer;
use App\Core\Persona\Http\Transformers\V3\Admin\PersonaTransformer;
use App\Core\Term\Http\Transformers\V3\Admin\TermTransformer;
use App\Core\User\Http\Transformers\V3\Admin\UserTransformer;
use App\Modules\CMS\Entities\Post;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;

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
        'author',
        'creator',
        'media',
        'reactions',
    ];

    /** You can un-comment fields that want never present:
     * 'updated_at',
     * ];*/

    /** You can un-comment fields that want never present:
     * 'updated_at',
     * ];*/

    /** You can un-comment fields that want never present:
     * 'updated_at',
     * ];*/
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

    /**
     * @deprecated TODO: use author instead then remove this
     * @see PostTransformer::includeAuthor()
     */
    public function includeUser(Post $post): Item
    {
        $user = $post->user;

        return $this->item($user, new UserTransformer($this->request), 'user');
    }

    /**
     * Include post author.
     *
     * @author Behnam Moradi
     */
    public function includeAuthor(Post $post): Item
    {
        $user = $post->author;

        return $this->item($user, new UserTransformer($this->request), 'author');
    }

    /**
     * Include post creator.
     *
     * @author Behnam Moradi
     */
    public function includeCreator(Post $post): Item
    {
        $user = $post->creator;

        return $this->item($user, new UserTransformer($this->request), 'creator');
    }

    public function includeMedia(Post $post): Collection
    {
        $media = $post->media;

        return $this->collection($media, new MediaTransformer($this->request), 'media');
    }

    /**
     * Include personas related to the post.
     */
    public function includePersonas(Post $post): Collection
    {
        $personas = $post->personas;

        return $this->collection($personas, new PersonaTransformer($this->request), 'personas');
    }

    //    public function includeReactions(Post $post): Collection
    //    {
    //        $reactions = $post->reactions;
    //
    //        return $this->collection($reactions, new ReactionTransformer($this->request), 'reactions');
    //    }
}
