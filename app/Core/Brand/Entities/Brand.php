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

namespace App\Core\Brand\Entities;

use App\Core\Attachment\Traits\HasAttachment;
use App\Core\Location\Entities\City;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaDefaultsEnum;
use App\Core\Media\Enums\MediaTransformTypeEnum;
use App\Core\Media\Services\Contracts\HasCoreMedia;
use App\Core\Media\Traits\InteractsWithCoreMedia;
use App\Core\Media\Utilities\MediaTransformUtility;
use App\Models\BaseModel;
use App\Models\Traits\AppendsAttributesToArray;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int    $id
 * @property string $slug
 * @property string $name_fa
 * @property string $name_en
 * @property string $logo
 * @property string $description
 * @property bool   $is_main
 * @property int    $order
 * @property int    $parent_id
 * @property Carbon $deleted_at
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * */
class Brand extends BaseModel implements HasCoreMedia
{
    use HasAttachment;
    use HasFactory;
    use SoftDeletes;
    use InteractsWithCoreMedia;
    use AppendsAttributesToArray;

    protected $table = 'core_brands';

    protected $guarded = [];

    public function getAppendToArray(): array
    {
        return ['logo'];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id', 'id');
    }

    public function contactInfos(): HasMany
    {
        return $this->hasMany(BrandContactInfo::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function supervisors(): HasMany
    {
        return $this->hasMany(BrandSupervisor::class);
    }

    public function getLogoAttribute(): array
    {
        return MediaTransformUtility::handle($this, MediaCollectionEnum::LOGO, MediaTransformTypeEnum::IMAGE);
    }

    public function getMediaDefaultReplacements(): array
    {
        return [
            MediaCollectionEnum::LOGO->value => MediaDefaultsEnum::LOGO->value,
        ];
    }
}
