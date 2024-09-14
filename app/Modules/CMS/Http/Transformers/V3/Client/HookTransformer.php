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

use App\Core\Attachment\Http\Transformers\V3\Client\AttachmentTransformer;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Http\Transformers\V3\Client\ImageTransformer;
use App\Core\Media\Http\Transformers\V3\Client\MediaTransformer;
use App\Core\Term\Http\Transformers\V3\Client\TermTransformer;
use App\Modules\CMS\Entities\Hook;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;

class HookTransformer extends BaseTransformer
{
    protected array $defaultIncludes = [
        'attachments',
        'media',
    ];

    protected array $availableIncludes = [
        'terms',
        'categories',
        'tags',
        'mainCategory',
        'shortLinks',
    ];

    protected array $hiddenFieldsInTransformMany = [];

    protected array $hiddenFieldsInTransformOne = [];

    protected array $blackListFields = [];

    protected array $additionalFields = [
        'hook_logo',
        'banner'
    ];

    public function includeTerms(Hook $hook): Collection
    {
        $terms = $hook->terms;

        return $this->collection($terms, new TermTransformer($this->request), 'terms');
    }

    public function includeAttachments(Hook $hook): Collection
    {
        $attachments = $hook->attachments;

        return $this->collection($attachments, new AttachmentTransformer($this->request), 'attachments');
    }

    public function includeMedia(Hook $hook): Collection
    {
        $media = $hook->media;

        return $this->collection($media, new MediaTransformer($this->request), 'media');
    }

    public function addBanner(Hook $hook): array|Collection
    {
        $image = $hook->getFirstMedia(MediaCollectionEnum::BANNER->value);
        if (!$image) {
            return [];
        }

        $imageTransformer = resolve(ImageTransformer::class);
        return $imageTransformer->transform($image);
    }

    public function addHookLogo(): ?string
    {
        return setting('logo_url') ?? setting('hook_landing_default_logo');
    }
}
