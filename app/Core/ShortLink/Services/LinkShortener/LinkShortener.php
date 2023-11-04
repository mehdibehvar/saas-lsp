<?php

namespace App\Core\ShortLink\Services\LinkShortener;

use App\Core\ShortLink\Entities\ShortLink;
use App\Core\ShortLink\Services\LinkShortener\DTOs\LinkData;
use App\Core\ShortLink\Services\LinkShortener\Exceptions\ShortenerExceptions;
use Illuminate\Support\Facades\Log;

class LinkShortener
{
    public function __construct(private readonly LinkShortenerManager $manager)
    {
    }

    public static function isActive(): bool
    {
        $provider = config('services.shortener.provider');
        $apiKey = config('services.shortener.api_key');

        return !is_null($provider) && !is_null($apiKey);
    }

    /**
     * @throws ShortenerExceptions
     */
    public function create(LinkData $linkData): ShortLink
    {
        $responseData = $this->manager->create($linkData);
        $shortLink = $this->prepareShortLink(new ShortLink(), $linkData, $responseData);
        $shortLink->save();
        /*
         *  In a special situation we need to add the UTM campaign parameter to the URL,
         *  The value of the UTM campaign parameter must be a slug,
         *  And because the SLUG may not exist at build time,
         *  We need to update the created short link again with the new URL which contains the UTM campaign parameter.
         */
        if ($this->isUtmCampaignBeQuantified($linkData)) {
            $linkData->setSlug($responseData['alias']);

            return $this->update($shortLink, $linkData);
        }

        return $shortLink;
    }

    public function retryingCreateWithoutSlug(LinkData $linkData): ?ShortLink
    {
        try {
            $linkData->setSlug(null);
            $shortLink = $this->create($linkData);
        } catch (ShortenerExceptions $e) {
            Log::error($e->getMessage(), array_merge(
                $linkData->toArray(),
                debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS)
            ));

            return null;
        }

        return $shortLink;
    }

    public function createAndSkipDuplicateSlug(LinkData $linkData): ?ShortLink
    {
        try {
            $shortLink = $this->create($linkData);
        } catch (ShortenerExceptions $e) {
            // If the link is not created for any reason,
            // we will try to shorten the link once again without specifying the slug
            $shortLink = $this->retryingCreateWithoutSlug($linkData);
        }

        return $shortLink;
    }

    /**
     * @throws ShortenerExceptions
     */
    public function update(ShortLink $shortLink, LinkData $linkData): ShortLink
    {
        $linkData = $this->utmManager($linkData);
        $responseData = $this->manager->update($shortLink->zaya_id, $linkData);
        $shortLink = $this->prepareShortLink($shortLink, $linkData, $responseData);
        $shortLink->save();

        return $shortLink;
    }

    private function isUtmCampaignBeQuantified(LinkData $linkData): bool
    {
        $url = $linkData->url;
        $queryParams = parse_url($url, PHP_URL_QUERY);
        if (empty($queryParams)) {
            return false;
        }
        parse_str($queryParams, $parameters);
        if (array_key_exists('utm_campaign', $parameters) || !array_key_exists('utm_source', $parameters)) {
            return false;
        }

        return true;
    }

    /*
     * UTM manager add utm_campaign param if utm_campaign not exists and utm_source exists.
     * In this case, the utm_campaign will be the slug value.
     */
    private function utmManager(LinkData $linkData): LinkData
    {
        if (!$this->isUtmCampaignBeQuantified($linkData)) {
            return $linkData;
        }

        $url = $linkData->url;
        parse_str(
            parse_url($url, PHP_URL_QUERY),
            $parameters
        );
        $parameters['utm_campaign'] = $linkData->slug;
        $linkData->setUrl(
            strtok($url, '?') . '?' . http_build_query($parameters)
        );

        return $linkData;
    }

    /**
     * @return bool|null
     *
     * @throws ShortenerExceptions
     */
    public function delete(ShortLink|int $shortLink)
    {
        if (is_int($shortLink)) {
            $shortLink = $this->getShortLink($shortLink);
        }
        $this->manager->delete($shortLink->zaya_id);

        return $shortLink->delete();
    }

    private function prepareShortLink(ShortLink $shortLink, LinkData $linkData, array $responseData): ShortLink
    {
        $shortLink->created_by = $linkData->creatorId;
        $shortLink->entity_type = $linkData->entityType;
        $shortLink->entity_id = $linkData->entityId;
        $shortLink->source = $linkData->source;
        $shortLink->zaya_id = $responseData['id'];
        $shortLink->slug = $responseData['alias'];
        $shortLink->url = $responseData['url'];
        $shortLink->short_url = $responseData['short_url'];
        $shortLink->domain_id = $responseData['domain'];

        return $shortLink;
    }

    /**
     * @throws ShortenerExceptions
     */
    private function getShortLink(int $shortLinkId): ShortLink
    {
        $shortLink = ShortLink::query()->find($shortLinkId);
        if (!$shortLink) {
            throw ShortenerExceptions::notFound();
        }

        return $shortLink;
    }
}
