<?php

namespace App\Core\ShortLink\LinkShortenerService\Contract;

use App\Core\ShortLink\LinkShortenerService\DTOs\DomainParams;
use App\Core\ShortLink\LinkShortenerService\DTOs\LinkData;
use App\Core\ShortLink\LinkShortenerService\DTOs\StatisticsParams;

interface Shortener
{
    public function create(LinkData $linkData): array;

    public function update(int $linkId, LinkData $linkData): array;

    public function delete(int $linkId): array;

    public function getDomains(DomainParams $domainParams): array;

    public function getStatistics(int $linkId, StatisticsParams $statisticsParams): array;
}
