<?php

namespace App\Modules\LMS\Entities\UserItem;

use App\Core\General\Utilities\Ip;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use App\Modules\LMS\Entities\Enrollment\Enrollment;
use App\Modules\LMS\Entities\Product\Product;
use App\Modules\LMS\Entities\Product\ProductItem;
use App\Modules\LMS\Exceptions\Business\UserItemApplicationException;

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

    public static function visited(User $user, ProductItem $productItem, Ip $ip): UserItem
    {
        $productItemId = is_null($productItem->root_item) ? $productItem->getKey() : $productItem->root_item;

        $userItem = UserItem::where('user_id', $user->id)->where('item_id', $productItemId)->first();

        if ($userItem) {
            return $userItem;
        }

        $userItem = new self();
        $userItem->user_id = $user->ID;
        $userItem->item_id = $productItemId;
        $userItem->visited_at = Carbon::now();
        $userItem->ip = $ip;
        $userItem->setProductAndEnrollment();
        $userItem->causes('user_item.visited', $userItem);
        $userItem->save();

        return $userItem;
    }

    public static function findByItemAndUser(int $user_id, int $item_id)
    {
        $productItem = ProductItem::find($item_id);
        $productItemId = is_null($productItem->root_item) ? $productItem->getKey() : $productItem->root_item;
        return UserItem::query()->where('user_id', $user_id)->where('item_id', $productItemId)->first();
    }

    /*Functions*/
    public function setProductAndEnrollment()
    {
        $this->product_id = $this->productItem->product->id;
        $enrollment = Enrollment::where('user_id', $this->user_id)->where('product_id', $this->product_id)->first();
        if ($enrollment)
            $this->enrollment_id = $enrollment->id ?? null;
        return $this;
    }

    public function markAsStarted(): UserItem
    {
        if ($this->isNotVisited()) {
            throw UserItemApplicationException::itIsNotVisited();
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
            throw UserItemApplicationException::itIsNotStarted();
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


    /*Accessors*/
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

    public function getUrlAttribute()
    {
        return $this->productItem->url;
    }

    /*Relations*/
    public function scopeNotCompleted($query)
    {
        return $query->whereNull('completed_at');
    }

    public function scopeStarted($query)
    {
        return $query->whereNotNull('started_at');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function productItem(): BelongsTo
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
}
