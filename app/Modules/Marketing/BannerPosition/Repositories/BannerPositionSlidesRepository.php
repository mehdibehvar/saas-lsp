<?php

declare(strict_types=1);

namespace App\Modules\Marketing\BannerPosition\Repositories;

use App\Modules\Marketing\BannerPosition\Entities\BannerPositionSlides;
use App\Services\SortOrder\Contracts\SortableRepository;
use Illuminate\Database\Eloquent\Builder;

class BannerPositionSlidesRepository extends SortableRepository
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

    public function getNextSortOrder(int $bannerPositionId): int
    {
        $lastSortOrder = $this->model
            ->where('banner_position_id', $bannerPositionId)
            ->where('is_active', true)
            ->where('deleted_at', null)
            ->max('sort_order');

        return $lastSortOrder ? $lastSortOrder + 1 : 1;
    }

    protected function scopeSortingQuery(): Builder
    {
        return parent::scopeSortingQuery()
            ->where('banner_position_id', $this->sortAdjustment->item->banner_position_id);
    }

    public function decrementOrderAbove(mixed $groupId, int $sortOrder): bool
    {
        $result = $this->model->getModel()
            ->where(column: 'banner_position_id', operator: $groupId)
            ->where(column: 'sort_order', operator: '>', value: $sortOrder)
            ->decrement(column: 'sort_order');

        if ($result) return true;

        return false;
    }
}
