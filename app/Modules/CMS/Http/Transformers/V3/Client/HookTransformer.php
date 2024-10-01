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

use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaTransformTypeEnum;
use App\Core\Media\Http\Transformers\V3\Client\MediaTransformer;
use App\Core\Media\Utilities\MediaTransformUtility;
use App\Core\Term\Http\Transformers\V3\Client\TermTransformer;
use App\Modules\CMS\Entities\Hook;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;

class HookTransformer extends BaseTransformer
{
    protected array $defaultIncludes = [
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

    public function includeMedia(Hook $hook): Collection
    {
        $media = $hook->media;

        return $this->collection($media, new MediaTransformer($this->request), 'media');
    }

    public function addBanner(Hook $hook): array|Collection
    {
        return MediaTransformUtility::handle($hook, MediaCollectionEnum::BANNER, MediaTransformTypeEnum::IMAGE);
    }

    public function addHookLogo(): ?string
    {
        return setting('logo_url') ?? setting('hook_landing_default_logo');
    }
}
