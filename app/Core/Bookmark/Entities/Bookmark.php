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
 *
 * @property string $entity_type
 * @property int $entity_id
 *
 * @property \Illuminate\Support\Carbon $deleted_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * @property User $user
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

    // return true for marked and false for unmark
    public static function toggle(string $entityType, int $entityId, $userId, $ip)
    {
        /* @var self $oldBookmark */
        $oldBookmark = self::withTrashed()
            ->where('entity_type', '=', $entityType)
            ->where('entity_id', '=', $entityId)
            ->where('user_id', '=', $userId)
            ->first();

        if ($oldBookmark) {
            if ($oldBookmark->deleted_at) {
                $oldBookmark->restore();

                return true;
            }
            $oldBookmark->delete();

            return false;
        }

        $bookmark = new self();
        $bookmark->user_id = $userId;
        $bookmark->entity_id = $entityId;
        $bookmark->entity_type = $entityType;
        $bookmark->ip = $ip;
        $bookmark->save();

        return true;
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
