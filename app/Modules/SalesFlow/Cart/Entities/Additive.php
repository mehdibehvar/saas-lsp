<?php

namespace App\Modules\SalesFlow\Cart\Entities;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property-read int $id
 * @property int $cart_item_id
 * @property array $data
 *
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property CartItem $cartItem
 */
class Additive extends BaseModel
{
    protected $table = 'salesflow_additives';

    protected $guarded = ['id'];

    protected $casts = [
        'data' => 'array'
    ];

    public function cartItem(): BelongsTo
    {
        return $this->belongsTo(CartItem::class);
    }
}
