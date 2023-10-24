<?php

namespace App\Core\ShortLink\LinkShortenerService\Contract;

use App\Core\ShortLink\LinkShortenerService\LinkData;

interface Shortener
{
    public function create(LinkData $linkData): array;

    public function update(int $linkId, LinkData $linkData): array;

    public function delete(int $linkId): array;

    public function getDomains(array $params = []): array;

    public function getStatistics(int $linkId, array $params = []): array;
}
