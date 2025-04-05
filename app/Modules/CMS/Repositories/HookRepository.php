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

use App\Modules\CMS\Criteria\RelatedHooksCriteria;
use App\Modules\CMS\Entities\Hook;
use App\Repositories\BaseRepository;

class HookRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'id'              => '=',
        'slug'            => 'like',
        'title_fa'        => 'like',
        'title_en'        => 'like',
        'description'     => 'like',
        'file'            => 'like',
        'banner'          => 'like',
        'persona_id'      => 'like',
        'status'          => 'in',
        'tags.slug'       => 'like',
        'categories.slug' => 'like',
    ];

    protected array $customFilters = [
        'related_hooks' => RelatedHooksCriteria::class,
    ];

    public function model()
    {
        return Hook::class;
    }
}
