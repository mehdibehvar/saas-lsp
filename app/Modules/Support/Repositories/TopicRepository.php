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

namespace App\Modules\Support\Repositories;

use App\Modules\Support\Entities\Topic;
use App\Repositories\BaseRepository;

class TopicRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'id'                => '=',
        'entity_id'         => '=',
        'entity_type'       => '=',
        'creator_id'        => '=',
        'resolved_by'       => '=',
        'last_replied_by'   => '=',
        'section'           => 'like',
        'hide_in_community' => 'like',
        'title'             => 'like',
        'content'           => 'like',
        'status'            => 'like',
        'views'             => 'like',
        'likes'             => 'like',
        'reply_count'       => 'like',
        'is_anonymous'      => 'in',
        'entity.product_id' => '=',
    ];

    public function model()
    {
        return Topic::class;
    }
}
