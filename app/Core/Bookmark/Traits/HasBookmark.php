<?php

namespace App\Core\Bookmark\Traits;

use App\Core\Bookmark\Entities\Bookmark;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * @property-read Collection|Bookmark[] $bookmarks
 */
trait HasBookmark
{
    public function bookmarks(): MorphMany
    {
        return $this->morphMany(Bookmark::class, 'entity');
    }

    public function currentUserMarked($userId)
    {
        return $this->bookmarks()->where('user_id', '=', $userId)->first();
    }
}
