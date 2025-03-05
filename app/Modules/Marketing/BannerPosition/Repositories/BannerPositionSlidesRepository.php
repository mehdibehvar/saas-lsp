<?php

declare(strict_types=1);

namespace App\Modules\Marketing\BannerPosition\Repositories;

use App\Modules\Marketing\BannerPosition\Entities\BannerPositionSlides;
use App\Repositories\BaseRepository;
use App\Services\SortOrder\Contracts\SortableRepository;

class BannerPositionSlidesRepository extends BaseRepository implements SortableRepository
{
    protected $fieldSearchable = [
        'id' => '=',
        'title' => 'like',
        'subtitle' => 'like',
        'banner_position_id' => '=',
        'is_active' => '=',
        'bannerPosition.slug' => '=',
        'starts_at' => 'like',
        'ends_at' => 'like',
    ];

    public function model(): string
    {
        return BannerPositionSlides::class;
    }

    public function decreaseOrderBetween(int $currentOrder, int $newOrder, mixed $groupId): bool
    {
        $result = $this->model->where('banner_position_id', $groupId)
            ->whereBetween('sort_order', [$currentOrder + 1, $newOrder])
            ->decrement('sort_order');

        if ($result) return true;

        return false;
    }

    public function increaseOrderBetween(int $currentOrder, int $newOrder, mixed $groupId): bool
    {
        $result = $this->model->where('banner_position_id', $groupId)
            ->whereBetween('sort_order', [$newOrder, $currentOrder - 1])
            ->increment('sort_order');

        if ($result) return true;

        return false;
    }

    public function getNextSortOrder(int $bannerPositionId): int
    {
        $lastSortOrder = $this->model
            ->where('banner_position_id', $bannerPositionId)
            ->max('sort_order');

        return $lastSortOrder ? $lastSortOrder + 1 : 1;
    }

    public function decrementOrderAbove(int $banner_position_id, int $sort_order): bool
    {
        $result = $this->model->where('banner_position_id', $banner_position_id)
            ->where('sort_order', '>', $sort_order)
            ->decrement('sort_order')
        ;
        if ($result) {
            return true;
        }

        return false;
    }
}
