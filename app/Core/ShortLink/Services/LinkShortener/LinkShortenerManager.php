<?php

namespace App\Core\ShortLink\Services\LinkShortener;

use App\Core\ShortLink\Services\LinkShortener\Contract\Shortener;
use App\Core\ShortLink\Services\LinkShortener\DTOs\DomainParams;
use App\Core\ShortLink\Services\LinkShortener\DTOs\LinkData;
use App\Core\ShortLink\Services\LinkShortener\DTOs\StatisticsParams;
use App\Core\ShortLink\Services\LinkShortener\Exceptions\ShortenerExceptions;

class LinkShortenerManager
{
    private Shortener $shortener;

    public function __construct()
    {
        $class = LinkShortenerMap::from(
            config('services.shortener.provider', 'zaya')
        )->getClass();
        $this->shortener = resolve($class);
    }

    /**
     * @throws ShortenerExceptions
     */
    public function create(LinkData $linkData): array
    {
        $response = $this->shortener->create($linkData);
        if (empty($response)) {
            throw ShortenerExceptions::connectionFailed();
        }
        if ($response['status'] != 200) {
            throw ShortenerExceptions::customErrorMessage(
                $this->getErrorMessage($response)
            );
        }

        return $response['data'];
    }

    /**
     * @throws ShortenerExceptions
     */
    public function update(int $linkId, LinkData $linkData): array
    {
        $response = $this->shortener->update($linkId, $linkData);
        if (empty($response)) {
            throw ShortenerExceptions::connectionFailed();
        }
        if ($response['status'] != 200) {
            throw ShortenerExceptions::customErrorMessage(
                $this->getErrorMessage($response)
            );
        }

        return $response['data'];
    }

    /**
     * @throws ShortenerExceptions
     */
    public function delete(int $linkId): bool
    {
        $response = $this->shortener->delete($linkId);
        if (empty($response)) {
            throw ShortenerExceptions::connectionFailed();
        }
        if ($response['status'] == 404) {
            return true;
        }

        if ($response['status'] != 200) {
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
        if (empty($response)) {
            throw ShortenerExceptions::connectionFailed();
        }
        if (isset($response['status']) && $response['status'] != 200) {
            throw ShortenerExceptions::customErrorMessage(
                $this->getErrorMessage($response)
            );
        }

        return $response;
    }

    /**
     * @throws ShortenerExceptions
     */
    public function getStatistics(int $linkId, StatisticsParams $statisticsParams): array
    {
        $response = $this->shortener->getStatistics($linkId, $statisticsParams);
        if (empty($response)) {
            throw ShortenerExceptions::connectionFailed();
        }
        if (isset($response['status']) && $response['status'] != 200) {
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

        if (is_array($response['message'])) {
            return collect(reset($response['message']))->first();
        }

        return $response['message'];
    }
}
