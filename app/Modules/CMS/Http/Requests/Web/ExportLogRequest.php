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

namespace App\Modules\CMS\Http\Requests\Web;

use App\Http\Requests\BaseRequest;
use App\Modules\CMS\Entities\HookDownload;
use App\Rules\ColumnExistsInTable;

class ExportLogRequest extends BaseRequest
{
    public function rules()
    {
        return [
            'columns' => ['nullable', 'string', new ColumnExistsInTable((new HookDownload())->getTable())],
        ];
    }
}
