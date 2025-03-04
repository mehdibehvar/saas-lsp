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

namespace App\Modules\LMS\Product\Http\Requests\V3\Admin;

use App\Core\Media\Entities\File;
use App\Http\Requests\BaseRequest;

class CertificationTemplateStoreRequest extends BaseRequest
{
    public function rules()
    {
        $fileTable = (new File)->getTable();
        return [
            'title' => ['required', 'string'],
            'content' => ['required', 'string'],
            'unique_id' => ['required', 'string', 'size:32', "exists:$fileTable,unique_id"],
        ];
    }

    public function attributes()
    {
        return [
            'title' => 'نام قالب مدرک',
            'content' => 'تمپلیت مدرک',
            'unique_id' => 'عکس پس زمینه مدرک',
        ];
    }
}
