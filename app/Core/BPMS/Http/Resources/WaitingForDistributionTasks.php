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
use App\Http\Resources\BaseResourceTransformer;
use App\Modules\HLMS\Entities\Course;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\Shop\Entities\Product as ShopProduct;
use Illuminate\Support\Facades\Vite;

/**
 * @property Task $resource
 */
class WaitingForDistributionTasks extends BaseResourceTransformer
{
    public function transform(): array
    {
        $defaultAvatar = Vite::asset('resources/assets/img/gravatar.jpeg');

        return [
            'id'               => $this->resource->id,
            'username'         => $this->resource->username,
            'mobile'           => $this->resource->mobile,
            'user_avatar'      => $this->resource?->user?->avatar_url ?? $defaultAvatar,
            'entity_title'     => $this->resource->entity_title,
            'entity_thumbnail' => $this->getEntityThumbnail(),
            'entity_price'     => $this->resource->entity_price ?? '-',
            'source'           => $this->getSource(),
        ];
    }

    private function getEntityThumbnail(): string
    {
        if (null === $this->resource->entity_type) {
            return Vite::asset('resources/assets/img/logo-icon.svg');
        }

        $thumbnail = match ($this->resource->entity_type) {
            (new Product())->getMorphClass()     => $this->resource->icon_multi_color,
            (new ShopProduct())->getMorphClass() => $this->resource?->main_image?->attachment?->full_url,
            (new Course())->getMorphClass()      => null,
        };

        return $thumbnail ?? Vite::asset('resources/assets/img/logo-icon.svg');
    }

    private function getSource(): string
    {
        if (null === $this->resource->payload->source) {
            return '-';
        }

        if (str_contains($this->resource->payload->source, 'landing')) {
            return 'لندینگ دوره';
        }

        return $this->resource->payload->source;
    }
}
