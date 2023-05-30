<?php

namespace App\Core\Bookmark\Traits;

use App\Core\Bookmark\Entities\Bookmark;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

trait HasBookmark
{
    public function bookmarks(): MorphToMany
    {
        return $this->morphToMany(Bookmark::class, 'entity');
    }

    public function hasBookmark(): bool
    {
        return (bool) $this->attachments->count();
    }
}
