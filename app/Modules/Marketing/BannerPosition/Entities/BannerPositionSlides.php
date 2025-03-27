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
use App\Services\SortOrder\Contracts\SortableEntity;
use App\Traits\SortableModel;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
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
class BannerPositionSlides extends BaseModel implements SortableEntity,HasCoreMedia
{
    use HasAttachment;
    use InteractsWithCoreMedia;
    use SoftDeletes;
    use SortableModel;

    protected $table = 'marketing_banner_position_slides';
    protected $fillable = [
        'banner_position_id',
        'link',
        'title',
        'subtitle',
        'color',
        'bg_pattern',
        'starts_at',
        'ends_at',
        'display_time_counter_hours',
        'sort_order',
        'is_active',
    ];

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

    public function getModuleName(): string
    {
        return 'marketing';
    }

    public function baseSortQuery(): Builder
    {
        return $this->newQuery()
            ->where('banner_position_id', $this->banner_position_id)
            ->where('is_active', true);
    }

   public function sortingColumnName(): string
   {
       return 'sort_order';
   }

    protected static function boot(): void
    {
        parent::boot();

        static::updating(function ($model) {
            if (!$model->isDirty('is_active')) return;

            if ($model->is_active == 1) {
                $model->sort_order = $model::findLastSortPosition([
                    "banner_position_id" => $model->banner_position_id,
                    "is_active" => true,
                ]);
            }

            if ($model->is_active == 0) $model->reorderItemsAfterPosition();
        });
    }
}
