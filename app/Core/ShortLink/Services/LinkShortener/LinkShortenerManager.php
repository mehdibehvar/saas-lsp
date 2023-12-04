<?php

namespace App\Core\ShortLink\Services\LinkShortener;

use App\Core\ShortLink\Services\LinkShortener\Contract\Shortener;
use App\Core\ShortLink\Services\LinkShortener\DTOs\DomainParams;
use App\Core\ShortLink\Services\LinkShortener\DTOs\FilterParams;
use App\Core\ShortLink\Services\LinkShortener\DTOs\LinkData;
use App\Core\ShortLink\Services\LinkShortener\DTOs\StatisticsParams;
use App\Core\ShortLink\Services\LinkShortener\Exceptions\ShortenerExceptions;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;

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
    public function all(FilterParams $params, ?int $timeout = null)
    {
        $response = $this->shortener->all($params, $timeout);
        if (empty($response)) {
            throw ShortenerExceptions::connectionFailed();
        }

        return $response['data'] ?? [];
    }

    public function getClicks(array $ids, ?int $timeout = null): array
    {
        try {
            $clicks = $this->all(
                (new FilterParams)->setIds(
                    implode(',', $ids)
                ),
                $timeout
            );
            $clicks = Arr::pluck($clicks, 'clicks', 'id');
        } catch (ShortenerExceptions $e) {
            Log::error($e->getMessage(), debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS));

            $clicks = [];
        }

        return $clicks;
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
