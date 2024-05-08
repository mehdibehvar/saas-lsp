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

namespace App\Modules\CMS\Http\Resources\Web;

use App\Core\General\Utilities\UrlParser;
use App\Http\Resources\BaseResourceTransformer;
use App\Modules\CMS\Enums\PostStatus;
use App\Modules\CMS\Enums\PostType;
use Illuminate\Database\Eloquent\Collection;

class CMSListResourceTransformer extends BaseResourceTransformer
{
    private ?Collection $categories = null;

    private ?Collection $tags = null;

    private ?Collection $podcastVideos = null;

    private ?Collection $galleries = null;

    private ?Collection $personas = null;

    private ?Collection $terms = null;

    private ?Collection $relatedHooks = null;

    private ?Collection $postCategories = null;

    private ?Collection $postTags;

    private int $postCategoriesCount = 0;

    private int $postTagsCount = 0;

    public function transform(): array
    {
        return [
            'entityType' => $this->resource->getMorphClass(),
            'post'       => $this->resource,
            // Because it was encoded both in the eloquent model (casts) and in the SeoController, it may need to be decoded again.
            'seo'        => is_array($this->resource->seo) ? $this->resource->seo : (is_string($this->resource->seo) ? json_decode($this->resource->seo, true) : []),
            'categories' => [
                'data'    => $this->getCategories(),
                'count'   => $this->getPostCategoriesCount(),
                'inline'  => implode(' | ', $this->getCategories()?->pluck('name_fa')->toArray() ?? []),
                'parents' => $this->getCategories()?->whereNull('parent'),
                'ids'     => $this->postCategories?->pluck('id')->toArray() ?? [],
            ],
            'tags' => [
                'data'   => $this->getTags(),
                'count'  => $this->getPostTagsCount(),
                'inline' => implode(' | ', $this->getTags()?->pluck('name_fa')->toArray() ?? []),
                'ids'    => $this->postTags?->pluck('id')->toArray() ?? [],
            ],
            'terms' => [
                'data' => $this->getTerms(),
                'ids'  => $this->getTerms()?->pluck('id')->toArray(),
            ],
            'podcast_videos' => $this->getPodcastVideos(),
            'galleries'      => $this->getGalleries(),
            'personas'       => $this->getPersonas(),
            'related_hooks'  => $this->getRelatedHooks(),
            'statuses'       => PostStatus::cases(),
            'types'          => PostType::cases(),
        ];
    }

    public function getPostCategories(): ?Collection
    {
        return $this->postCategories;
    }

    public function setPostCategories(?Collection $postCategories): self
    {
        $this->postCategories = $postCategories;

        return $this;
    }

    public function getPostTags(): ?Collection
    {
        return $this->postTags;
    }

    public function setPostTags(?Collection $postTags): self
    {
        $this->postTags = $postTags;

        return $this;
    }

    public function getCategories(): ?Collection
    {
        return $this->categories;
    }

    public function setCategories(?Collection $categories): self
    {
        $this->categories = $categories;

        return $this;
    }

    public function getTags(): ?Collection
    {
        return $this->tags;
    }

    public function setTags(?Collection $tags): self
    {
        $this->tags = $tags;

        return $this;
    }

    public function getPodcastVideos(): ?Collection
    {
        return $this->podcastVideos;
    }

    public function setPodcastVideos(?Collection $podcastVideos): self
    {
        $this->podcastVideos = $podcastVideos;

        return $this;
    }

    public function getGalleries(): ?Collection
    {
        return $this->galleries;
    }

    public function setGalleries(?Collection $galleries): self
    {
        $this->galleries = $galleries;

        return $this;
    }

    public function getPersonas(): ?Collection
    {
        return $this->personas;
    }

    public function setPersonas(?Collection $personas): self
    {
        $this->personas = $personas;

        return $this;
    }

    public function getTerms(): ?Collection
    {
        return $this->terms;
    }

    public function setTerms(?Collection $terms): self
    {
        $this->terms = $terms;

        return $this;
    }

    public function getRelatedHooks(): ?Collection
    {
        if (!$this->relatedHooks) {
            return null;
        }

        $this->relatedHooks->each(static function ($hook): void {
            $hook->landing_url = $hook->landing_short_url ?? UrlParser::parse($hook, setting('hook_url_variabled'));
        });

        return $this->relatedHooks;
    }

    public function setRelatedHooks(?Collection $relatedHooks): self
    {
        $this->relatedHooks = $relatedHooks;

        return $this;
    }

    public function setPostCategoriesCount(int $count): self
    {
        $this->postCategoriesCount = $count;

        return $this;
    }

    public function getPostCategoriesCount(): int
    {
        return $this->postCategoriesCount;
    }

    public function setPostTagsCount(int $count): self
    {
       $this->postTagsCount = $count;

       return $this;
    }

    public function getPostTagsCount(): int
    {
        return $this->postTagsCount;
    }
}
