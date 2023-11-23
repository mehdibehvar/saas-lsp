<?php

namespace App\Modules\Marketing\Campaign\Http\Controllers\API;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Modules\Marketing\Campaign\Entities\Campaign;

class CampaignController
{
    public function primaryCampaign()
    {
        $campaign = Campaign::getPrimaryCampaign();

        return JsonResponse::success('', $campaign);
    }
}
