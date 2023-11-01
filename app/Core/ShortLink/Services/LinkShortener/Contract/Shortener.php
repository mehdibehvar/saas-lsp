<?php

namespace App\Core\ShortLink\Services\LinkShortener\Contract;

use App\Core\ShortLink\Services\LinkShortener\DTOs\DomainParams;
use App\Core\ShortLink\Services\LinkShortener\DTOs\LinkData;
use App\Core\ShortLink\Services\LinkShortener\DTOs\StatisticsParams;

interface Shortener
{
    public function create(LinkData $linkData): array;

    public function update(int $linkId, LinkData $linkData): array;

    public function delete(int $linkId): array;

    public function getDomains(DomainParams $domainParams): array;

    public function getStatistics(int $linkId, StatisticsParams $statisticsParams): array;
}
