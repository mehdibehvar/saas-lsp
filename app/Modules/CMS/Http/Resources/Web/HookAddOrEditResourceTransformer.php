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
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaConversionEnum;
use App\Core\Media\Enums\MediaTransformTypeEnum;
use App\Core\Media\Utilities\MediaTransformUtility;
use App\Http\Resources\BaseResourceTransformer;
use App\Modules\CMS\Entities\Hook;
use App\Modules\CMS\Enums\HookDownloadType;
use App\Modules\CMS\Enums\HookStatus;
use Illuminate\Database\Eloquent\Collection;

class HookAddOrEditResourceTransformer extends BaseResourceTransformer
{
    private Collection $personas;

    private Collection $categories;

    private Collection $tags;

    public function transform(): array
    {
        return [
            'hook'                => $this->hook(),
//            'attachments'         => $this->attachments(),
            'media'               => $this->media(),
            'personas'            => $this->personas,
            'categories'          => $this->categories,
            'tags'                => $this->tags,
            'statuses'            => HookStatus::cases(),
            'hook-landing-fields' => config('cms.hook-landing-fields'),
            'hook-download-type'  => HookDownloadType::cases(),
        ];
    }

    public function getPersonas(): Collection
    {
        return $this->personas;
    }

    public function setPersonas(Collection $personas): self
    {
        $this->personas = $personas;

        return $this;
    }

    public function getCategories(): Collection
    {
        return $this->categories;
    }

    public function setCategories(Collection $categories): self
    {
        $this->categories = $categories;

        return $this;
    }

    public function getTags(): Collection
    {
        return $this->tags;
    }

    public function setTags(Collection $tags): self
    {
        $this->tags = $tags;

        return $this;
    }

    private function hook(): Hook
    {
        $hook                = $this->resource;
        $hook->term_ids      = $hook->terms->pluck('id')->all();
        $hook->landing_url   = UrlParser::parse($hook, setting('hook_url_variabled'));

        return $hook;
    }

    private function media(): array
    {
        if (!$this->resource->id) {
            return [];
        }

        /** @var Hook $hook * */
        $hook = $this->resource;

        return [
            'file' => MediaTransformUtility::handle($hook, MediaCollectionEnum::ATTACHMENT),
            'banner' => MediaTransformUtility::handle($hook, MediaCollectionEnum::BANNER, MediaTransformTypeEnum::IMAGE)
//            'file'   => $hook->attachments()->whereJsonContains('payload->type', 'file')->first(),
//            'banner' => $hook->attachments()->whereJsonContains('payload->type', 'banner')->first(),
        ];
    }
}
