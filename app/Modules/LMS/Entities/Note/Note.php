<?php

namespace Modules\LMS\Entities\Note;

use Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Modules\LMS\Entities\Product\Product;
use Modules\LMS\Entities\Product\ProductItem;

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
    protected $guarded = ['id'];

    /*Functions*/

    public static function new(int $userId, int $itemId, string $note, int $second = 0): self
    {
        $note = new self();
        $note->user_id = $userId;
        $note->item_id = $itemId;
        $note->note = $note;
        $note->second = $second;

        return $note;
    }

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
