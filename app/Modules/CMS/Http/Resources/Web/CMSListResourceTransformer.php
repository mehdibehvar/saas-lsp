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

    public function transform(): array
    {
        return [
            'post'       => $this->resource,
            'categories' => [
                'data'    => $this->getCategories(),
                'count'   => $this->getCategoriesCount(),
                'inline'  => implode(' | ', $this->getCategories()?->pluck('name_fa')->toArray() ?? []),
                'parents' => $this->getCategories()?->whereNull('parent'),
            ],
            'tags' => [
                'data'   => $this->getTags(),
                'count'  => $this->getTagsCount(),
                'inline' => implode(' | ', $this->getTags()?->pluck('name_fa')->toArray() ?? []),
                'ids'    => $this->getTags()?->pluck('id')->toArray(),
            ],
            'podcast_videos' => $this->getPodcastVideos(),
            'galleries'      => $this->getGalleries(),
            'personas'       => $this->getPersonas(),
            'related_hooks'  => $this->getRelatedHooks(),
            'statuses'       => PostStatus::cases(),
            'types'          => PostType::cases(),
        ];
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

    private function getCategoriesCount(): int
    {
        return $this->getCategories()?->count() ?? 0;
    }

    private function getTagsCount(): int
    {
        return $this->getTags()?->count() ?? 0;
    }
}
