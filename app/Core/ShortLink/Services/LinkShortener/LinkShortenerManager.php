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

namespace App\Core\ShortLink\Services\LinkShortener;

use App\Core\ShortLink\Services\LinkShortener\Contract\Shortener;
use App\Core\ShortLink\Services\LinkShortener\DTOs\DomainParams;
use App\Core\ShortLink\Services\LinkShortener\DTOs\FilterParams;
use App\Core\ShortLink\Services\LinkShortener\DTOs\LinkData;
use App\Core\ShortLink\Services\LinkShortener\DTOs\StatisticsParams;
use App\Core\ShortLink\Services\LinkShortener\Exceptions\ShortenerExceptions;
use Illuminate\Support\Arr;

class LinkShortenerManager
{
    private Shortener $shortener;

    public function __construct()
    {
        $provider        = config('services.shortener.provider');
        $class           = LinkShortenerMap::from($provider)->getClass();
        $this->shortener = resolve($class);
    }

    public function all(FilterParams $params, ?int $timeout = null)
    {
        $response = $this->shortener->all($params, $timeout);

        return $response['data'] ?? [];
    }

    public function getClicks(array $ids, ?int $timeout = null): array
    {
        $clicks = $this->all(
            (new FilterParams())->setIds(
                implode(',', $ids)
            ),
            $timeout
        );

        return Arr::pluck($clicks, 'clicks', 'id');
    }

    /**
     * @throws ShortenerExceptions
     */
    public function create(LinkData $linkData): array
    {
        $response = $this->shortener->create($linkData);

        if (200 !== $response['status']) {
            throw ShortenerExceptions::customErrorMessage(
                $this->getErrorMessage($response)
            );
        }

        return $response['data'] ?? [];
    }

    /**
     * @throws ShortenerExceptions
     */
    public function getLinkDetails(int $providerId, ?int $timeout = null): array
    {
        $response = $this->shortener->details($providerId, $timeout);

        if (200 !== $response['status']) {
            throw ShortenerExceptions::customErrorMessage(
                $this->getErrorMessage($response)
            );
        }

        return $response['data'] ?? [];
    }

    /**
     * @throws ShortenerExceptions
     */
    public function update(int $linkId, LinkData $linkData): array
    {
        $response = $this->shortener->update($linkId, $linkData);

        if (200 !== $response['status']) {
            throw ShortenerExceptions::customErrorMessage(
                $this->getErrorMessage($response)
            );
        }

        return $response['data'] ?? [];
    }

    /**
     * @throws ShortenerExceptions
     */
    public function delete(int $linkId): bool
    {
        $response = $this->shortener->delete($linkId);

        if (404 === $response['status']) {
            return true;
        }

        if (200 !== $response['status']) {
            throw ShortenerExceptions::customErrorMessage(
                $this->getErrorMessage($response)
            );
        }

        return true;
    }

    /**
     * @throws ShortenerExceptions
     */
    public function getDomains(?DomainParams $domainParams = null): array
    {
        $response = $this->shortener->getDomains(
            $domainParams ?? DomainParams::empty()
        );

        if (isset($response['status']) && 200 !== $response['status']) {
            throw ShortenerExceptions::customErrorMessage(
                $this->getErrorMessage($response)
            );
        }

        return $response['data'] ?? [];
    }

    /**
     * @throws ShortenerExceptions
     */
    public function getDomainsForSelect(?DomainParams $domainParams = null): array
    {
        $results = [];
        $domains = $this->getDomains($domainParams);

        foreach ($domains as $domain) {
            $results[] = [
                'key'   => $domain['id'],
                'value' => str_replace(['http://', 'https://'], '', $domain['name']),
            ];
        }

        return $results;
    }

    /**
     * @throws ShortenerExceptions
     */
    public function getStatistics(int $linkId, StatisticsParams $statisticsParams): array
    {
        $response = $this->shortener->getStatistics($linkId, $statisticsParams);

        if (isset($response['status']) && 200 !== $response['status']) {
            throw ShortenerExceptions::customErrorMessage(
                $this->getErrorMessage($response)
            );
        }

        return $response;
    }

    private function getErrorMessage(array $response): string
    {
        if (!isset($response['message'])) {
            return 'در ارتباط با سرویس دهنده مشکلی رخ داده است.';
        }

        if (\is_array($response['message'])) {
            return collect(reset($response['message']))->first();
        }

        return $response['message'];
    }
}
