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

namespace App\Modules\Portfolio\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class PortfolioUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
        'id' => 'required',
        'status' => 'required',
        'name' => 'required',
        'start_date' => 'required',
        'end_date' => 'required',
        'url' => 'required',
        'description' => 'required',
        'thumbnail_uri' => 'required',
        'video_uri' => 'required',
        'progress_percent' => 'required',
        'brand_id' => 'required',
    ];*/
    }
}
