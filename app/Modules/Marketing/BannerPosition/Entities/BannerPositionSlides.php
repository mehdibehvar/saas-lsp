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

namespace App\Modules\Marketing\BannerPosition\Entities;

use App\Core\Attachment\Traits\HasAttachment;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaTransformTypeEnum;
use App\Core\Media\Services\Contracts\HasCoreMedia;
use App\Core\Media\Traits\InteractsWithCoreMedia;
use App\Core\Media\Utilities\MediaTransformUtility;
use App\Models\BaseModel;
use App\Modules\Marketing\BannerPosition\Database\factories\BannerPositionSlideFactory;
use App\Services\SortOrder\Contracts\SortableEntity;
use App\Traits\HasSorting;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int         $id
 * @property int         $banner_position_id
 * @property null|string $link
 * @property null|string $title
 * @property null|string $subtitle
 * @property null|string $color
 * @property null|int    $bg_pattern
 * @property null|Carbon $starts_at
 * @property null|Carbon $ends_at
 * @property null|int    $display_time_counter_hours
 * @property null|int    $sort_order
 * @property bool        $is_active
 * @property null|Carbon $created_at
 * @property null|Carbon $updated_at
 */
class BannerPositionSlides extends BaseModel implements SortableEntity, HasCoreMedia
{
    use HasAttachment;
    use HasFactory;
    use HasSorting;
    use InteractsWithCoreMedia;
    use SoftDeletes;

    protected $table = 'marketing_banner_position_slides';

    protected $guarded = [];

    protected $casts = [
        'starts_at' => 'date',
        'ends_at'   => 'date',
    ];

    public function bannerPosition(): BelongsTo
    {
        return $this->belongsTo(BannerPosition::class, 'banner_position_id');
    }

    public function getImageAttribute(): array
    {
        return MediaTransformUtility::handle($this, MediaCollectionEnum::IMAGE, MediaTransformTypeEnum::IMAGE);
    }

    /**
     * Get the module name.
     */
    public function getModuleName(): string
    {
        return 'marketing';
    }

    /**
     * Get the base query for sorting.
     */
    public function baseSortQuery(): Builder
    {
        return $this->newQuery()
            ->where('banner_position_id', $this->banner_position_id)
            ->where('is_active', true)
        ;
    }

    /**
     * Get the column name used for sorting.
     */
    public function sortingColumnName(): string
    {
        return 'sort_order';
    }

    protected static function boot(): void
    {
        parent::boot();

        static::updating(static function ($model): void {
            if (!$model->isDirty('is_active')) {
                return;
            }

            if (1 === $model->is_active) {
                $model->sort_order = $model->determineNextSortOrderAtEnd();
            }

            if (0 === $model->is_active) {
                $model->reorderItemsAfterRemoval();
            }
        });
    }

    protected static function newFactory(): BannerPositionSlideFactory
    {
        return BannerPositionSlideFactory::new();
    }
}
