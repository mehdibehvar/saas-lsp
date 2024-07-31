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

namespace App\Modules\Marketing\Campaign\Http\Controllers\API;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Modules\Marketing\Campaign\Services\CampaignService;

class CampaignController
{
    public function primaryCampaign()
    {
        $campaign = CampaignService::getCampaignBanner();

        return JsonResponse::success('', $campaign?->toArray() ?? []);
    }
}
