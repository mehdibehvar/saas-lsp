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

namespace App\Core\BPMS\Http\Resources;

use App\Core\BPMS\Entities\Task;
use App\Core\Media\Enums\MediaDefaultReplacementEnum;
use App\Http\Resources\BaseResourceTransformer;
use App\Modules\HLMS\Entities\Course;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\Shop\Entities\Product as ShopProduct;

/**
 * @property Task $resource
 */
class WaitingForDistributionTasks extends BaseResourceTransformer
{
    public function transform(): array
    {
        return [
            'id'               => $this->resource->id,
            'username'         => $this->resource->username,
            'mobile'           => $this->resource->mobile,
            'user_avatar'      => $this->resource?->user?->avatar_image_url ?? get_default_media(MediaDefaultReplacementEnum::AVATAR),
            'entity_title'     => $this->resource->entity_title,
            'entity_thumbnail' => $this->getEntityThumbnail(),
            'entity_price'     => $this->resource->entity_price ?? '-',
            'source'           => $this->resource->source?->title     ?? '-',
        ];
    }

    private function getEntityThumbnail(): string
    {
        if (null === $this->resource->entity_type) {
            return get_default_media(MediaDefaultReplacementEnum::LOGO);
        }

        return match ($this->resource->entity_type) {
            (new Product())->getMorphClass()     => get_media_url($this->resource?->icon_multi_color ?? [], get_default_media(MediaDefaultReplacementEnum::LOGO)),
            (new ShopProduct())->getMorphClass() => get_media_url($this->resource?->main_image ?? [], get_default_media(MediaDefaultReplacementEnum::LOGO)),
//            (new Product())->getMorphClass()     => $this->resource->icon_multi_color,
            (new Course())->getMorphClass()      => null,
        };
    }
}
