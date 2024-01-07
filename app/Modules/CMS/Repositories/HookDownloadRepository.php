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

use App\Modules\CMS\Entities\HookDownload;
use Prettus\Repository\Eloquent\BaseRepository;

class HookDownloadRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'id'       => '=',
        'hook_id'  => '=',
        'new_user' => 'like',
        'count'    => 'like',
    ];

    public function model()
    {
        return HookDownload::class;
    }
}
