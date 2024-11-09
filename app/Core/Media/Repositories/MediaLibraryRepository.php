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

namespace App\Core\Media\Repositories;

use App\Core\Media\Entities\MediaLibrary;
use App\Core\Media\Repositories\Contracts\MediaRepository;
use App\Repositories\BaseRepository;

class MediaLibraryRepository extends BaseRepository implements MediaRepository
{
    protected $fieldSearchable = [
        'id'              => '=',
//        'original_name'   => 'like',
        'name'            => 'like',
        'mime_type'       => 'like',
        'size'            => '=',
        'collection_name' => 'like',
        'model_id'        => '=',
        'model_type'      => '=',
        'uuid'            => '=',
        'status'          => '=',
    ];

    public function model(): string
    {
        return MediaLibrary::class;
    }
}
