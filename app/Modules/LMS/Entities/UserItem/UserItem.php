<?php

namespace App\Modules\Product\Models\UserItem;

use App\Core\Model;
use App\Core\ValueObjects\Ip;
use App\Modules\Enrollment\Enrollment;
use App\Modules\Product\Exceptions\InvalidUserItemState;
use App\Modules\Product\Models\Product\Product;
use App\Modules\Product\Models\Product\ProductItem;
use App\Modules\User\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int id
 * @property int user_id
 * @property int item_id
 * @property string ip
 * @property int visit_count
 * @property Carbon visited_at
 * @property Carbon started_at
 * @property Carbon completed_at
 * @property Enrollment enrollment
 */
class UserItem extends Model
{
    public $timestamps = false;
    protected $guarded = [];
    protected $dates = ['visited_at', 'started_at', 'completed_at'];

    public static function visited(User $user, ProductItem $product_item, Ip $ip): UserItem
    {
        $productItemId = is_null($product_item->root_item) ? $product_item->getKey() : $product_item->root_item;

        $user_item = UserItem::where('user_id', $user->ID)->where('item_id', $productItemId)->first();

        if ($user_item)
            return $user_item;


        $user_item = new UserItem;
        $user_item->user_id = $user->ID;
        $user_item->item_id = $productItemId;
        $user_item->visited_at = Carbon::now();
        $user_item->ip = $ip;
        $user_item->setProductAndEnrollment();
        $user_item->causes('user_item.visited', $user_item);
        $user_item->save();
        return $user_item;
    }

    public function setProductAndEnrollment()
    {
        $this->product_id = $this->product_item->product->id;
        $enrollment = Enrollment::where('user_id', $this->user_id)->where('product_id', $this->product_id)->first();
        if ($enrollment) 
            $this->enrollment_id = $enrollment->id ?? null;
        return $this;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product_item(): BelongsTo
    {
        return $this->belongsTo(ProductItem::class, 'item_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function enrollment()
    {
        return $this->belongsTo(Enrollment::class, 'enrollment_id');
    }

    public function getUrlAttribute()
    {
        return $this->product_item->url;
    }

    public function markAsStarted(): UserItem
    {
        if ($this->isNotVisited()) {
            throw InvalidUserItemState::causeOfItsNotVisited($this->id);
        }

        if ($this->isNotStarted()) {
            $this->started_at = Carbon::now();
            $this->causes('user_item.started', $this);
        }
        return $this;
    }


    public function markAsCompleted(): UserItem
    {
        if ($this->isNotStarted()) {
            throw InvalidUserItemState::causeOfItsNotStarted($this->id);
        }

        if ($this->isNotCompleted()) {
            $this->completed_at = Carbon::now();
            $this->causes('user_item.completed', $this);
        }
        return $this;
    }

    private function isNotVisited(): bool
    {
        return is_null($this->visited_at);
    }

    private function isNotStarted(): bool
    {
        return is_null($this->started_at);
    }

    private function isNotCompleted(): bool
    {
        return is_null($this->completed_at);
    }

    public function incrementVisitCount(): UserItem
    {
        $this->visit_count = $this->visit_count + 1;
        return $this;
    }

    public function getIsVisitedAttribute(): bool
    {
        return !is_null($this->attributes['visited_at']);
    }

    public function getIsStartedAttribute(): bool
    {
        return !is_null($this->attributes['started_at']);
    }

    public function getIsCompletedAttribute(): bool
    {
        return !is_null($this->attributes['completed_at']);
    }

    public function getStatusStrAttribute(): string
    {
        if ($this->completed_at) {
            return 'completed';
        }
        if ($this->started_at) {
            return 'started';
        }
        if ($this->visited_at) {
            return 'visited';
        }
        return '';
    }

    public static function findByItemAndUser(int $user_id, int $item_id)
    {
        $productItem = ProductItem::find($item_id);
        $productItemId = is_null($productItem->root_item) ? $productItem->getKey() : $productItem->root_item;
        return UserItem::query()->where('user_id', $user_id)->where('item_id', $productItemId)->first();
    }

    public function scopeNotCompleted($query)
    {
        return $query->whereNull('completed_at');
    }

    public function scopeStarted($query)
    {
        return $query->whereNotNull('started_at');
    }

}