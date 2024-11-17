<?php

namespace App\Modules\CMS\Entities;

use App\Models\BaseModel;
use App\Modules\CMS\Entities\Post;
use App\Modules\CMS\Entities\Series;

class PostsSeries extends BaseModel
{
    protected $table = 'cms_posts_series';

    protected $fillable = [
        'post_id',
        'series_id',
        'order',
    ];

    /**
     * Get the post that belongs to the series.
     */
    public function post()
    {
        return $this->belongsTo(Post::class, 'post_id');
    }

    /**
     * Get the series that the post belongs to.
     */
    public function series()
    {
        return $this->belongsTo(Series::class, 'series_id');
    }
}
