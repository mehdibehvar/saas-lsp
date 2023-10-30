<?php

namespace App\Core\ShortLink\Services\LinkShortener\Shorteners;

use App\Core\ShortLink\Services\LinkShortener\Contract\Shortener;
use App\Core\ShortLink\Services\LinkShortener\DTOs\DomainParams;
use App\Core\ShortLink\Services\LinkShortener\DTOs\LinkData;
use App\Core\ShortLink\Services\LinkShortener\DTOs\StatisticsParams;
use Tousanco\LaravelZaya\Domain;
use Tousanco\LaravelZaya\Link;
use Tousanco\LaravelZaya\Stats;

class Zaya implements Shortener
{
    public function details(int $linkId): array
    {
        return Link::details($linkId);
    }

    public function create(LinkData $linkData): array
    {
        return Link::create($linkData->url, [
            'alias' => $linkData->slug,
            'domain' => $linkData->domainId,
        ]);
    }

    public function update(int $linkId, LinkData $linkData): array
    {
        return Link::update($linkId, [
            'url' => $linkData->url,
            'alias' => $linkData->slug,
        ]);
    }

    public function delete(int $linkId): array
    {
        return Link::delete($linkId);
    }

    public function getDomains(DomainParams $domainParams): array
    {
        return Domain::all($domainParams->toArray());
    }

    public function getStatistics(int $linkId, StatisticsParams $statisticsParams): array
    {
        return Stats::total($linkId, $statisticsParams->toArray());
    }
}
