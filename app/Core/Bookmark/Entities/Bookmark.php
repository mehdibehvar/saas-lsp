<?php

namespace App\Core\Bookmark\Entities;

use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Core\Bookmark\Database\Factories\BookmarkFactory;

/**
 * @property int $id
 * @property int $user_id
 * @property string $ip
 * @property string $note
 *
 * @property string $entity_type
 * @property int $entity_id
 *
 * @property \Illuminate\Support\Carbon $deleted_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * @property User $user
 * @property Model $entity
 */
class Bookmark extends Model
{
    use SoftDeletes, HasFactory;

    protected $table = 'core_bookmarks';

    protected $guarded = ['id'];

    protected static function newFactory(): BookmarkFactory
    {
        return BookmarkFactory::new();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function entity(): MorphTo
    {
        return $this->morphTo('entity');
    }
}
