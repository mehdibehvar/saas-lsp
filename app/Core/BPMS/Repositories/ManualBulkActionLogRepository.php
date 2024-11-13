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

namespace App\Core\BPMS\Repositories;

use App\Core\BPMS\Entities\ManualBulkActionLog;
use App\Repositories\BaseRepository;

class ManualBulkActionLogRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'id' => '=',
        'user_id' => '=',
        'workflow_export_id' => '=',
    ];

    public function model()
    {
        return ManualBulkActionLog::class;
    }
}
