<?php

namespace App\Core\ShortLink\LinkShortenerService\Shorteners;

use App\Core\ShortLink\LinkShortenerService\Contract\Shortener;
use App\Core\ShortLink\LinkShortenerService\LinkData;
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

    public function getDomains(array $params = []): array
    {
        return Domain::all($params);
    }

    public function getStatistics(int $linkId, array $params = []): array
    {
        return Stats::total($linkId, $params);
    }
}
