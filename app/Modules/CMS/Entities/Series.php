<?php

declare(strict_types=1);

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

use App\Core\Media\Services\Contracts\HasCoreMedia;
use App\Core\Media\Traits\InteractsWithCoreMedia;
use App\Models\BaseModel;
use App\Modules\CMS\Enums\SeriesStatus;
use App\Modules\CMS\Enums\SeriesType;


class Series extends BaseModel implements HasCoreMedia
{

    use InteractsWithCoreMedia;

    protected $table = 'cms_series';

    protected $fillable = [
        'slug',
        'title_fa',
        'title_en',
        'type',
        'description',
        'thumbnail',
        'status',
        'cache',
        'created_by'
    ];

    protected $casts = [
        'type' => SeriesType::class,
        'status' => SeriesStatus::class,
    ];

}
