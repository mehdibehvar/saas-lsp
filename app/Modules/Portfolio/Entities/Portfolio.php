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

namespace App\Modules\Portfolio\Entities;

use App\Core\Attachment\Traits\HasAttachment;
use App\Core\Attribute\Entities\Attribute as AttributeEntity;
use App\Core\Brand\Entities\Brand;
use App\Core\Term\Entities\HasTerm;
use App\Models\BaseModel;
use App\Modules\Portfolio\Enums\PortfolioStatus;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int             $id
 * @property PortfolioStatus $status
 * @property string          $name
 * @property Carbon          $start_date
 * @property Carbon          $end_date
 * @property string          $url
 * @property string          $description
 * @property string          $thumbnail_uri
 * @property string          $video_uri
 * @property int             $progress_percent
 * @property int             $brand_id
 * @property Carbon          $deleted_at
 * @property Carbon          $created_at
 * @property Carbon          $updated_at
 * */
class Portfolio extends BaseModel
{
    use HasAttachment;
    use HasFactory;
    use HasTerm;
    use SoftDeletes;

    public $table = 'portfolios';

    public $guarded = [];

    public $casts = [
        'status'           => PortfolioStatus::class,
        'progress_percent' => 'int',
    ];

    public function startDateFa(): Attribute
    {
        return Attribute::make(
            get: fn () => to_persian(verta($this->attributes['start_date'])->format('%d %B Y')),
        );
    }

    public function endDateFa(): Attribute
    {
        return Attribute::make(
            get: fn () => to_persian(verta($this->attributes['end_date'])->format('%d %B Y')),
        );
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function attributes(): MorphToMany
    {
        return $this->morphToMany(AttributeEntity::class, 'entity', 'core_entity_attribute_values')->withPivot([
            'value_id',
        ]);
    }
}
