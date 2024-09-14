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

namespace App\Modules\CMS\Http\Transformers\V3\Admin;

use App\Core\Attachment\Http\Transformers\V3\Admin\AttachmentTransformer;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Http\Transformers\V3\Admin\MediaTransformer;
use App\Core\Media\Http\Transformers\V3\Client\ImageTransformer;
use App\Core\Term\Http\Transformers\V3\Admin\TermTransformer;
use App\Modules\CMS\Entities\Hook;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;

class HookTransformer extends BaseTransformer
{
//    protected array $defaultIncludes = [
//        'attachments',
//    ];

    protected array $availableIncludes = [
        'terms',
        'categories',
        'tags',
        'mainCategory',
        'shortLinks',
    ];

    protected array $hiddenFieldsInTransformMany = [];

    protected array $hiddenFieldsInTransformOne = [];

    protected array $blackListFields = [
        'file',
        'banner',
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

    public function includeBanner(Hook $hook): Item
    {
        $image = $hook->getFirstMedia(MediaCollectionEnum::BANNER->value);

        return $this->item($image, new ImageTransformer($this->request), 'banner');
    }
}
