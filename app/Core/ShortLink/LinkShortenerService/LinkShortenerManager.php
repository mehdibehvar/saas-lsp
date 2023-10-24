<?php

namespace App\Core\ShortLink\LinkShortenerService;

use App\Core\ShortLink\LinkShortenerService\Contract\Shortener;
use App\Core\ShortLink\LinkShortenerService\Exceptions\ShortenerExceptions;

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
        if ($response['status'] != 200) {
            throw ShortenerExceptions::customErrorMessage(
                collect(reset($response['message']))->first()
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
        if ($response['status'] != 200) {
            throw ShortenerExceptions::customErrorMessage(
                collect(reset($response['message']))->first()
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
        if ($response['status'] == 404) {
            return true;
        }

        if ($response['status'] != 200) {
            throw ShortenerExceptions::customErrorMessage(
                collect(reset($response['message']))->first()
            );
        }

        return true;
    }

    /**
     * @throws ShortenerExceptions
     */
    public function getDomains(array $params = []): array
    {
        $response = $this->shortener->getDomains($params);
        if (isset($response['status']) && $response['status'] != 200) {
            throw ShortenerExceptions::customErrorMessage(
                collect(reset($response['message']))->first()
            );
        }

        return $response;
    }
}
