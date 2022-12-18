<?php

namespace App\Modules\Product\Models\Note;

use App\Core\Model;
use App\Modules\Product\Models\Product\Product;
use App\Modules\Product\Models\Product\ProductItem;
use App\Modules\User\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int id
 * @property int user_id
 * @property int item_id
 * @property int second
 * @property string note
 * @property Carbon created_at
 */
class Note extends Model
{
    const UPDATED_AT = null;
    protected $guarded = ['id'];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function product_item(): BelongsTo
    {
        return $this->belongsTo(ProductItem::class, 'item_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
    
    public function getFormattedSecondAttribute(): string
    {
        return gmdate("H:i:s", $this->attributes['second']);
    }
}