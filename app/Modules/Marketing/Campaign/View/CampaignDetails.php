<?php

namespace App\Modules\Marketing\Campaign\View;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\ShortLink\Services\LinkShortener\LinkShortenerManager;
use App\Modules\Marketing\Campaign\Entities\Campaign;
use Illuminate\View\Component;

class CampaignDetails extends Component
{
    public function __construct(public Campaign $campaign, private LinkShortenerManager $manager)
    {
    }

    public function render()
    {
        $clicks = $this->manager->getClicks(
            $this->campaign->shortLinks->pluck('provider_id')->toArray(),
            config('shortLink.timeout_for_click_statistics')
        );

        $data = [];
        foreach ($this->campaign->shortLinks as $shortLink) {
            $data[] = [
                'short_url' => $shortLink->short_url,
                'details' => [
                    'کلیک' => $clicks[$shortLink->provider_id] ?? 0,
                    'user' => $this->campaign->utmLogs
                        ->where('source', '=', $shortLink->source->value)
                        ->where('entity_type', '=', 'users')->count(),
                    'سبد خرید' => $this->campaign->utmLogs
                        ->where('source', '=', $shortLink->source->value)
                        ->where('entity_type', '=', 'salesflow_carts')->count(),
                    'ثبت نامی' => $this->campaign->utmLogs
                        ->where('source', '=', $shortLink->source->value)
                        ->where('entity_type', '=', 'lms_enrollments')->count(),
                    'پرداخت' => $this->campaign->utmLogs
                        ->where('source', '=', $shortLink->source->value)
                        ->where('entity_type', '=', 'salesflow_payments')->count(),
                    'کامنت' => $this->campaign->utmLogs
                        ->where('source', '=', $shortLink->source->value)
                        ->where('entity_type', '=', 'core_comments')->count(),
                    'تسک' => $this->campaign->utmLogs
                        ->where('source', '=', $shortLink->source->value)
                        ->where('entity_type', '=', 'bpms_tasks')->count(),
                ],
            ];
        }

        return WebResponse::view(
            'modules.marketing.campaign.components._campaign-details',
            compact('data')
        );
    }
}
