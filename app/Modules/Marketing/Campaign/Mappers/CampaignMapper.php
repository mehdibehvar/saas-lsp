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

namespace App\Modules\Marketing\Campaign\Mappers;

use App\Modules\Marketing\Campaign\DTOs\CampaignData;
use App\Modules\Marketing\Campaign\Entities\Campaign;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CampaignMapper
{
    public static function entityMap(CampaignData $data, Campaign $campaign): Campaign
    {
        $campaign->title                = $data->title;
        $campaign->slug                 = $data->slug;
        $campaign->description          = $data->description;
        $campaign->landing_url          = $data->landingUrl;
        $campaign->is_active            = $data->isActive;
        $campaign->banner_display_state = $data->bannerDisplayState;
        $campaign->starts_at            = $data->startsAt->startOfDay();
        $campaign->ends_at              = $data->endsAt->endOfDay();

        return $campaign;
    }

    public static function requestMap(Request $request): CampaignData
    {
        $data      = new CampaignData(
            slug       : $request->get('slug'),
            title      : $request->get('title'),
            landingUrl : $request->get('landing_url'),
            description: (string) $request->get('description'),
            startsAt   : Carbon::parse($request->get('starts_at')),
            endsAt     : Carbon::parse($request->get('ends_at')),
        );
        $data->isActive           = (bool) $request->get('is_active');
        $data->bannerDisplayState = !$request->get('hide_banner');

        return $data;
    }
}
