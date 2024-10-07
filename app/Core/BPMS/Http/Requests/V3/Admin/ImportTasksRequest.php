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

namespace App\Core\BPMS\Http\Requests\V3\Admin;

use App\Http\Requests\BaseRequest;

class ImportTasksRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'excel' => 'required|file|mimeTypes:' .
                'application/vnd.ms-office,' .
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,' .
                'application/vnd.ms-excel',
            'owners'              => 'required|array',
            'owners.*'            => 'numeric|exists:users,id',
            'dispatcher_duration' => 'required|integer',
            'related_product'     => 'required|string',
            'verify'              => 'required|in:on',
            'pinned'              => 'nullable|in:on',
        ];
    }

    public function attributes(): array
    {
        return [
            'dispatcher_at'       => 'بازه زمانی توزیع',
            'owners'              => 'پیگیری کننده‌ها',
            'dispatcher_duration' => 'باره زمانی توزیع',
            'related_product'     => 'محصول مرتبط',
        ];
    }
}
