<?php

namespace App\Core\Bookmark\Traits;

use App\Core\Bookmark\Entities\Bookmark;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait HasBookmark
{
    public function bookmarks(): MorphMany
    {
        return $this->morphMany(Bookmark::class, 'entity');
    }

    public function hasBookmark(): bool
    {
        return (bool) $this->bookmarks->count();
    }
}
