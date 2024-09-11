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

namespace App\Modules\CMS\Repositories;

use App\Modules\CMS\Entities\Post;
use App\Repositories\BaseRepository;

class PostRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'title'     => 'like',
        'content'   => 'like',
        'meta'      => 'like',
        'slug'      => 'like',
        'note'      => 'like',
        'author_id' => '=',
        'type'      => 'in',
        'status'    => 'in',
        'tags.slug' => 'like',
    ];

    public function model()
    {
        return Post::class;
    }
}
