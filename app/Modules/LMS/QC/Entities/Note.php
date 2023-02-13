<?php

namespace App\Modules\LMS\QC\Entities;

use App\Core\User\Entities\User;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int id
 * @property int user_id
 * @property int product_id
 * @property int item_id
 * @property int second
 * @property string note
 * @property \Illuminate\Support\Carbon created_at
 */
class Note extends Model
{
    public $table = 'lms_notes';

    protected $guarded = [];

    /*Functions*/

    /*Accessors*/
    public function getFormattedSecondAttribute(): string
    {
        return gmdate("H:i:s", $this->attributes['second']);
    }

    /*Relations*/
    public function owner(): BelongsTo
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
}
