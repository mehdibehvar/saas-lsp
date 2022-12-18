<?php

namespace App\Modules\Product\Models\Review;
use App\Core\Model;
use App\Modules\Product\Models\Attachment\AttachmentStatus;
use App\Modules\Product\Models\Attachment\AttachmentType;
use App\Modules\Product\Models\Product\Product;
use App\Modules\Product\Models\Product\ProductItem;
use App\Modules\Support\Models\Topic\Question;
use App\Modules\User\User;
use App\Services\Date\DateConverter;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Carbon;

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
 * @property int rate
 * @property int parent_id
 * @property ReviewStatus status
 * @property Carbon created_at
 */

class Review extends Model
{

    const UPDATED_AT = null;

    protected $guarded = ['id'];

    protected $casts = [
        'type' => ReviewType::class,
        'status' => ReviewStatus::class,
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class,'user_id');
    }    
    
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class,'product_id');
    }

    public function productItem(): BelongsTo
    {
        return $this->belongsTo(ProductItem::class,'item_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class,'parent_id');
    }


    public static function productReviews(int $product_id,$status = null,$randomOrder = true){
        $reviews = self::where('product_id',$product_id);
        if(is_null($status))
            $reviews = $reviews->where('status',ReviewStatus::PUPLIC_REVIEW());
        if($randomOrder)
            return $reviews->inRandomOrder()->get();
        return $reviews->get();
    }

    public static function itemReviews(int $item_id,$status = null){
        $reviews = self::where('item_id',$item_id);
        if(is_null($status))
            $reviews = $reviews->where('status',ReviewStatus::PUPLIC_REVIEW());
        return $reviews->get();
    }


    public static function newForItem(ProductItem $item,int $user_id,string $comment,int $rate): self
    {
        $review = new static;
        $review->type = ReviewType::ITEM_REVIEW();
        $review->user_id = $user_id;
        $review->product_id = $item->product_id;
        $review->item_id = $item->id;
        $review->comment = $comment;
        $review->rate = $rate;
        return $review;
    }

    public static function newForProduct($product_id,int $user_id,string $comment,int $rate): self
    {
        $review = new static;
        $review->type = ReviewType::PRODUCT_REVIEW();
        $review->user_id = $user_id;
        $review->product_id = $product_id;
        $review->comment = $comment;
        $review->rate = $rate;
        return $review;
    }

}