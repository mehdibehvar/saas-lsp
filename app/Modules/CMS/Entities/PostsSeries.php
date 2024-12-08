<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\CMS\Entities;

use App\Models\BaseModel;

class PostsSeries extends BaseModel
{
    protected $table = 'cms_posts_series';

    /**
     * The attributes that aren't mass assignable.
     *
     * @var array<string>
     */
    protected $guarded = [
        'id',
        'post_id',
        'series_id',
        'created_at',
        'updated_at',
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
