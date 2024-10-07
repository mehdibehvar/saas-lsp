<?php

namespace App\Core\ShortLink\Http\Controllers;

use App\Core\ShortLink\Entities\ShortLink;
use App\Core\ShortLink\Http\Transformers\ShortLinkStatsTransformer;
use App\Core\ShortLink\Services\LinkShortener\DTOs\StatisticsParams;
use App\Core\ShortLink\Services\LinkShortener\Exceptions\ShortenerExceptions;
use App\Core\ShortLink\Services\LinkShortener\LinkShortenerManager;
use Symfony\Component\HttpFoundation\Response;

class ShortLinkStatsController
{
    public function __construct(private readonly LinkShortenerManager $shortenerService)
    {
    }

    /**
     * @throws ShortenerExceptions
     */
    public function stats(ShortLink $shortLink)
        {
            try {
                $stats = $this->shortenerService->getStatistics(
                    $shortLink->provider_id,
                    new StatisticsParams(now()->subDays(90), now())
                );
            } catch (ShortenerExceptions $e) {
                abort(Response::HTTP_FORBIDDEN, $e->getMessage());
            }

            $clicksChart = (resolve(ShortLinkStatsTransformer::class,['resource' => $stats]))->transform();
            $linkDetails = $this->shortenerService->getLinkDetails($shortLink->provider_id);

            return view(
                'modules.core.short-link.stats',
                compact('shortLink', 'stats', 'clicksChart','linkDetails')
            );
        }
}
