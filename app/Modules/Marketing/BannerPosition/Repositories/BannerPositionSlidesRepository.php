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

namespace App\Modules\Marketing\BannerPosition\Repositories;

use App\Modules\Marketing\BannerPosition\Entities\BannerPositionSlides;
use App\Services\SortOrder\Contracts\SortableRepository;
use Illuminate\Database\Eloquent\Builder;

class BannerPositionSlidesRepository extends SortableRepository
{
    protected $fieldSearchable = [
        'id'                  => '=',
        'title'               => 'like',
        'subtitle'            => 'like',
        'banner_position_id'  => '=',
        'is_active'           => '=',
        'bannerPosition.slug' => '=',
        'starts_at'           => 'like',
        'ends_at'             => 'like',
    ];

    public function model(): string
    {
        return BannerPositionSlides::class;
    }

    public function getNextSortOrder(int $bannerPositionId): int
    {
        $lastSortOrder = $this->model
            ->where('banner_position_id', $bannerPositionId)
            ->where('is_active', true)
            ->where('deleted_at', null)
            ->max('sort_order')
        ;

        return $lastSortOrder ? $lastSortOrder + 1 : 1;
    }

    public function reorderItemsAfterPosition(int $bannerPositionId, int $sortOrder): int
    {
        return $this->model->getModel()
            ->where(column: 'banner_position_id', operator: $bannerPositionId)
            ->where(column: 'sort_order', operator: '>', value: $sortOrder)
            ->decrement(column: 'sort_order')
        ;
    }

    protected function scopeSortingQuery(): Builder
    {
        return parent::scopeSortingQuery()
            ->where(
                column: 'banner_position_id',
                operator: $this->sortAdjustment->item->banner_position_id
            )
        ;
    }
}
