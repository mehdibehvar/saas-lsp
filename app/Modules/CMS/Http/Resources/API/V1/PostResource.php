<?php

declare(strict_types=1);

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

namespace App\Modules\CMS\Http\Resources\API\V1;

use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaTransformTypeEnum;
use App\Core\Media\Utilities\MediaTransformUtility;
use App\Core\User\Entities\User;
use App\Utilities\TOC;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     *
     * @return array
     */
    public function toArray($request)
    {
        return array_merge(
            $this->resource->toArray(),
            [
                'content'       => null === $this->content ? '' : do_shortcode($this->content),
                'mainCategory'  => $this->mainCategory,
                'readingTime'   => $this->readingTime,
                'commentsCount' => $this->comments_count,
                'comments'      => $this->comments,
                'author'        => $this->author(),
                'is_featured'   => $this->is_featured,
                'views'         => $this->views,
                'likes'         => $this->likes,
                'dislikes'      => $this->dislikes,
                'rates'         => $this->rates,
                'attachments'   => $this->postAttachments,
                'related_posts' => $this->related_posts,
                'toc_menus'     => (new TOC())->generate(do_shortcode($this->content)),
//                'thumbnail' => $this->main_thumbnail
                'thumbnail' => MediaTransformUtility::handle($this->resource, MediaCollectionEnum::IMAGE, MediaTransformTypeEnum::IMAGE),
            ]
        );
    }

    private function author(): User
    {
//        $this->user->avatar_url = AvatarUtility::user($this->user);
        $this->user->avatar = MediaTransformUtility::handle($this->user, MediaCollectionEnum::AVATAR, MediaTransformTypeEnum::IMAGE);

        return $this->user;
    }
}
