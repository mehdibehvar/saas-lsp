<?php

namespace App\Core\ShortLink\Services\LinkShortener\Shorteners;

use App\Core\ShortLink\Services\LinkShortener\Contract\Shortener;
use App\Core\ShortLink\Services\LinkShortener\DTOs\DomainParams;
use App\Core\ShortLink\Services\LinkShortener\DTOs\FilterParams;
use App\Core\ShortLink\Services\LinkShortener\DTOs\LinkData;
use App\Core\ShortLink\Services\LinkShortener\DTOs\StatisticsParams;
use Tousanco\LaravelZaya\Domain;
use Tousanco\LaravelZaya\Link;
use Tousanco\LaravelZaya\Stats;

class Zaya implements Shortener
{
    public function all(FilterParams $params, ?int $timeout = null): array
    {
        return Link::all($params->toArray(), $timeout);
    }

    public function details(int $linkId, ?int $timeout = null): array
    {
        return Link::details($linkId, $timeout);
    }

    public function create(LinkData $linkData, ?int $timeout = null): array
    {
        return Link::create(
            $linkData->url,
            [
                'alias' => $linkData->slug,
                'domain' => $linkData->domainId,
            ],
            $timeout
        );
    }

    public function update(int $linkId, LinkData $linkData, ?int $timeout = null): array
    {
        return Link::update(
            $linkId,
            [
                'url' => $linkData->url,
                'alias' => $linkData->slug,
            ],
            $timeout
        );
    }

    public function delete(int $linkId, ?int $timeout = null): array
    {
        return Link::delete($linkId, $timeout);
    }

    public function getDomains(DomainParams $domainParams, ?int $timeout = null): array
    {
        return Domain::all($domainParams->toArray(), $timeout);
    }

    public function getStatistics(int $linkId, StatisticsParams $statisticsParams, ?int $timeout = null): array
    {
        return Stats::total($linkId, $statisticsParams->toArray(), $timeout);
    }
}
