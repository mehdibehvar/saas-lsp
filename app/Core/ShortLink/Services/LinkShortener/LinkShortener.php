<?php

namespace App\Core\ShortLink\Services\LinkShortener;

use App\Core\ShortLink\Entities\ShortLink;
use App\Core\ShortLink\Services\LinkShortener\DTOs\LinkData;
use App\Core\ShortLink\Services\LinkShortener\Exceptions\ShortenerExceptions;

class LinkShortener
{
    public function __construct(private readonly LinkShortenerManager $manager)
    {
    }

    /**
     * @throws ShortenerExceptions
     */
    public function create(LinkData $linkData): ShortLink
    {
        $responseData = $this->manager->create($linkData);
        $shortLink = $this->prepareShortLink(new ShortLink(), $linkData, $responseData);
        $shortLink->save();

        return $shortLink;
    }

    /**
     * @throws ShortenerExceptions
     */
    public function update(ShortLink $shortLink, LinkData $linkData): ShortLink
    {
        $responseData = $this->manager->update($shortLink->zaya_id, $linkData);
        $shortLink = $this->prepareShortLink($shortLink, $linkData, $responseData);
        $shortLink->save();

        return $shortLink;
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
