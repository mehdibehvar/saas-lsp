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

namespace App\Modules\CMS\Mappers;

use App\Core\General\Utilities\OrNull;
use App\Core\User\Entities\User;
use App\Modules\CMS\DTOs\PostDTO;
use App\Modules\CMS\Entities\Post;
use App\Modules\CMS\Enums\PostStatus;
use App\Modules\CMS\Enums\PostType;
use Illuminate\Http\Request;

/**
 * Mapper class for Post entity and DTO conversions.
 *
 * This class provides static methods to map between Post entities, DTOs,
 * and HTTP requests. It ensures proper data transformation and type safety
 * during these conversions.
 */
class PostMapper
{
    /**
     * Creates a PostModifyDTO from an HTTP request.
     *
     * Extracts data from the request and user to create a new PostModifyDTO instance.
     * Handles proper type conversion for enums and provides default values where needed.
     *
     * Required fields:
     * - title: Post title
     * - slug: URL-friendly identifier
     * - type: Post type
     * - main_category: Main category ID
     *
     * Optional fields:
     * - status: Post status (defaults to Draft)
     * - author_id: Author ID
     * - is_featured: Featured status
     * - deadline: Post deadline
     * - category_ids: Category IDs
     * - tag_ids: Tag IDs
     * - persona_ids: Persona IDs
     * - vocabulary_en: English vocabulary
     * - vocabulary_fa: Persian vocabulary
     * - seo: SEO data
     * - note: Post note
     * - unique_id: Unique identifier
     *
     * @param Request   $request      The HTTP request containing post data
     * @param null|User $creator      The authenticated user creating/updating the post
     * @param null|Post $existingPost The existing post for update operations
     *
     * @return PostDTO A new DTO instance populated with request data
     */
    public static function requestMap(
        Request $request,
        ?User $creator = null,
        ?Post $existingPost = null
    ): PostDTO {
        $isUpdate = null !== $existingPost;

        // For updates, use existing values if not provided in the request
        $title = $request->get('post_title') ?? ($isUpdate ? $existingPost->title : null);
        $slug  = $request->get('slug')       ?? ($isUpdate ? $existingPost->slug : null);

        // For type, try to get from request or use existing
        $type = null;
        if ($request->has('type')) {
            $type = PostType::from($request->get('type'));
        } elseif ($isUpdate) {
            $type = $existingPost->type;
        }

        // For main category, try to get from request or use existing
        $mainCategory = null;
        if ($request->has('main_category')) {
            $mainCategory = OrNull::intOrNull($request->get('main_category'));
        } elseif ($isUpdate) {
            $mainCategory = $existingPost->main_category->id;
        }

        $postData = new PostDTO(
            title: $title,
            slug: $slug,
            postType: $type,
            mainCategory: $mainCategory,
        );

        $postData->creatorId    = $creator?->id;
        $postData->status       = $request->has('status') ? PostStatus::from($request->get('status')) : null;
        $postData->wpSlug       = $request->get('wp_slug');
        $postData->content      = $request->get('content');
        $postData->authorId     = OrNull::intOrNull($request->get('author_id'));
        $postData->isFeatured   = $request->boolean('is_featured');
        $postData->deadline     = $request->get('deadline');
        $postData->categoryIds  = $request->get('category_ids');
        $postData->tagIds       = $request->get('tag_ids');
        $postData->personaIds   = $request->get('persona_ids');
        $postData->vocabularyEn = $request->get('vocabulary_en');
        $postData->vocabularyFa = $request->get('vocabulary_fa');
        $postData->seo          = $request->get('seo');
        $postData->note         = $request->get('note');
        $postData->uniqueId     = $request->get('unique_id');

        return $postData;
    }

    /**
     * Maps a PostModifyDTO to a Post entity.
     *
     * Updates or creates a Post entity with data from the provided DTO.
     * This method handles the conversion of DTO properties to their corresponding
     * entity fields, maintaining proper data types and relationships.
     *
     * @param Post    $post The target Post entity to map data into
     * @param PostDTO $dto  The source DTO containing the data
     *
     * @return Post The updated Post entity
     */
    public static function entityMap(Post $post, PostDTO $dto): Post
    {
        $post->slug          = $dto->slug;
        $post->wp_slug       = $dto->wpSlug;
        $post->content       = $dto->content;
        $post->type          = $dto->type;
        $post->author_id     = $dto->authorId;
        $post->creator_id    = $dto->creatorId;
        $post->title         = $dto->title;
        $post->status        = $dto->status;
        $post->is_featured   = $dto->isFeatured;
        $post->deadline      = $dto->deadline;
        $post->category_ids  = $dto->categoryIds;
        $post->main_category = $dto->mainCategory;
        $post->tag_ids       = $dto->tagIds;
        $post->persona_ids   = $dto->personaIds;
        $post->vocabulary_en = $dto->vocabularyEn;
        $post->vocabulary_fa = $dto->vocabularyFa;
        $post->seo           = $dto->seo;
        $post->note          = $dto->note;
        $post->unique_id     = $dto->uniqueId;

        return $post;
    }
}
