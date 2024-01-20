<?php

namespace App\Modules\LMS\QC\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use App\Core\General\Utilities\DateTime;
use App\Modules\LMS\QC\Enums\ReviewRate;
use App\Modules\LMS\QC\Enums\ReviewType;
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
    use SoftDeletes;

    public $table = 'lms_reviews';

    protected $guarded = [];

    protected $casts = [
        'status' => ReviewStatus::class,
        'rate' => ReviewRate::class,
    ];

    public static function itemReviews(int $itemId, $status = null, array $with = [])
    {
        $reviews = self::query()
            ->with($with)
            ->where('entity_type', ReviewType::ItemReview->getMorphClass())
            ->where('entity_id', $itemId);
        if (is_null($status)) {
            $reviews = $reviews->where('status', ReviewStatus::PublicReview);
        }

        $reviews->orderByDesc('id');

        return $reviews->get();
    }

    public static function for(Model $item, int $userId, int $rate, string $comment = null): self
    {
        $review = new static;
        $review->entity_type = $item->getMorphClass();
        $review->entity_id = $item->getKey();
        $review->user_id = $userId;
        $review->comment = $comment;
        $review->rate = $rate;
        return $review;
    }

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
