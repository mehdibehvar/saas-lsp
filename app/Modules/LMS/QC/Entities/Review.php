<?php

namespace App\Modules\LMS\QC\Entities;

use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use App\Core\General\Utilities\DateTime;
use App\Modules\LMS\QC\Enums\ReviewRate;
use App\Modules\LMS\QC\Enums\ReviewStatus;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int id
 * @property string entity_type
 * @property int entity_id
 * @property int user_id
 * @property string comment
 * @property ReviewRate rate
 * @property int parent_id
 * @property ReviewStatus status
 * @property Carbon created_at
 */
class Review extends BaseModel
{
//    use SoftDeletes;

    public $table = 'lms_reviews';

    protected $guarded = [
        'id'
    ];

    protected $casts = [
        'status' => ReviewStatus::class,
        'rate' => ReviewRate::class,
    ];

    /*Accessors*/
    public function getRateInPersianAttribute(): string
    {
        return ReviewRate::from($this->attributes['rate'])->toPersian();
    }

    public function getCreatedAtInPersianAttribute(): string
    {
        return DateTime::toJalaliWithPersianNumber(Carbon::parse($this->attributes['created_at']));
    }

    public function getStatusInPersianAttribute(): string
    {
        return ReviewStatus::from($this->attributes['status'])->toPersian();
    }

    /*Relations*/
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function entity():MorphTo
    {
        return $this->morphTo();
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }
}
