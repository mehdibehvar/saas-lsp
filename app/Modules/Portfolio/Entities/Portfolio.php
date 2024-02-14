<?php

namespace App\Modules\Portfolio\Entities;

use App\Core\Attachment\Traits\HasAttachment;
use Illuminate\Database\Eloquent\Casts\Attribute;
use App\Core\Brand\Entities\Brand;
use App\Core\Term\Entities\HasTerm;
use App\Models\BaseModel;
use App\Modules\Portfolio\Enums\PortfolioStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use App\Core\Attribute\Entities\Attribute as AttributeEntity;

/**
 * @property int $id
 * @property PortfolioStatus $status
 * @property string $name
 * @property Carbon $start_date
 * @property Carbon $end_date
 * @property string $url
 * @property string $description
 * @property string $thumbnail_uri
 * @property string $video_uri
 * @property int $progress_percent
 * @property int $brand_id
 *
 * @property Carbon $deleted_at
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * */
class Portfolio extends BaseModel
{
    use HasFactory, HasTerm, HasAttachment, SoftDeletes;

    public $table = 'portfolios';

    public $guarded = [];

    public $casts = [
        'status' => PortfolioStatus::class,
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
