<?php

namespace App\Modules\LMS\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Modules\LMS\Entities\Review\Review;

class ReviewFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Review::query();
    }

    public function search(string $keyword = null): self
    {
        $this->query
            ->orWhere('comment', 'like', "%$keyword%")
            ->orWhere('teachers_comment', 'like', "%$keyword%")
            ->orWhere('criticism', 'like', "%$keyword%")
            ->orWhere('audio_url', 'like', "%$keyword%")
            ->orWhere('video_url', 'like', "%$keyword%");

        return $this;
    }
}
