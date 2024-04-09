<?php

namespace App\Modules\Marketing\Campaign\Http\Controllers\API;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Modules\Marketing\Campaign\Services\CampaignService;

class CampaignController
{
    public function primaryCampaign()
    {
        $campaign = CampaignService::getPrimaryCampaign('lms_products');

        return JsonResponse::success('', $campaign?->toArray() ?? []);
    }
}
