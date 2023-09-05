<?php

namespace App\Modules\LMS\QC\Entities;

use Illuminate\Support\Carbon;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;
use App\Core\General\Utilities\DateTime;
use App\Modules\LMS\QC\Enums\ReviewRate;
use App\Modules\LMS\QC\Enums\ReviewType;
use App\Modules\LMS\QC\Enums\ReviewStatus;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int id
 * @property ReviewType type
 * @property int user_id
 * @property int product_id
 * @property int item_id
 * @property string comment
 * @property string criticism
 * @property string audio_url
 * @property string video_url
 * @property ReviewRate rate
 * @property int parent_id
 * @property ReviewStatus status
 * @property Carbon created_at
 */
class Review extends Model
{
    public $table = 'lms_reviews';

//    protected $guarded = ['id'];

    protected $casts = [
        'type' => ReviewType::class,
        'status' => ReviewStatus::class,
        'rate' => ReviewRate::class,
    ];

    public static function productReviews(int $product_id, $status = null, $randomOrder = true)
    {
        $reviews = self::where('product_id', $product_id);
        if (is_null($status))
            $reviews = $reviews->where('status', ReviewStatus::PublicReview);
        if ($randomOrder)
            return $reviews->inRandomOrder()->get();
        return $reviews->get();
    }

    public static function itemReviews(int $itemId, $status = null, array $with = [])
    {
        $reviews = self::query()
            ->with($with)
            ->where('item_id', $itemId);
        if (is_null($status)) {
            $reviews = $reviews->where('status', ReviewStatus::PublicReview);
        }

        $reviews->orderByDesc('id');

        return $reviews->get();
    }

    public static function newForItem(ProductItem $item, int $user_id, string $comment, int $rate): self
    {
        $review = new static;
        $review->type = ReviewType::ItemReview;
        $review->user_id = $user_id;
        $review->product_id = $item->product_id;
        $review->item_id = $item->id;
        $review->comment = $comment;
        $review->rate = ReviewRate::from($rate);
        return $review;
    }

    public static function newForProduct(int $productId, int $userId, string $comment, int $rate, string $audioUrl = null, string $videoUrl = null): self
    {
        $review = new static;
        $review->type = ReviewType::ProductReview;
        $review->product_id = $productId;
        $review->user_id = $userId;
        $review->comment = $comment;
        $review->rate = $rate;
        $review->audio_url = $audioUrl;
        $review->video_url = $videoUrl;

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

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function productItem(): BelongsTo
    {
        return $this->belongsTo(ProductItem::class, 'item_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }
}
