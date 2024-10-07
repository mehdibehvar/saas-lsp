<?php

namespace App\Core\ShortLink\Services\LinkShortener\Contract;

use App\Core\ShortLink\Services\LinkShortener\DTOs\DomainParams;
use App\Core\ShortLink\Services\LinkShortener\DTOs\FilterParams;
use App\Core\ShortLink\Services\LinkShortener\DTOs\LinkData;
use App\Core\ShortLink\Services\LinkShortener\DTOs\StatisticsParams;

interface Shortener
{
    public function all(FilterParams $params, ?int $timeout = null): array;

    public function create(LinkData $linkData, ?int $timeout = null): array;

    public function update(int $linkId, LinkData $linkData, ?int $timeout = null): array;

    public function delete(int $linkId, ?int $timeout = null): array;

    public function details(int $linkId, ?int $timeout = null): array;

    public function getDomains(DomainParams $domainParams, ?int $timeout = null): array;

    public function getStatistics(int $linkId, StatisticsParams $statisticsParams, ?int $timeout = null): array;
}
