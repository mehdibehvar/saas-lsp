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

namespace App\Modules\Portfolio\Http\Resources\Web;

use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaConversionEnum;
use App\Core\Media\Services\Contracts\MediaService;
use App\Http\Resources\BaseResourceTransformer;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class PortfolioListResourceTransformer extends BaseResourceTransformer
{
    private ?Collection $categories = null;

    public function transform(): array
    {
        return [
            'categories' => $this->getCategories(),
            'portfolios' => $this->portfolios(),
        ];
    }

    public function setCategories(?Collection $categories = null): self
    {
        $this->categories = $categories;

        return $this;
    }

    public function getCategories(): ?Collection
    {
        return $this->categories;
    }

    private function portfolios(): LengthAwarePaginator
    {
        foreach ($this->resource->items() as $portfolio) {
            $portfolio->main_category_title = $portfolio->categories->first()?->name_fa;
            $portfolio->start_date_fa       = to_persian(verta($portfolio->start_date)->format('%d %B Y'));
            $portfolio->end_date_fa         = to_persian(verta($portfolio->end_date)->format('%d %B Y'));


            $portfolio->thumbnail_uri = $portfolio->getFirstMediaUrl(MediaCollectionEnum::IMAGE->value, MediaConversionEnum::SMALL_THUMBNAIL->value);
        }

        return $this->resource;
    }
}
