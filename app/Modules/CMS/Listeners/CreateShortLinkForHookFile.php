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

namespace App\Modules\CMS\Listeners;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\ShortLink\Entities\ShortLink;
use App\Core\ShortLink\Services\LinkShortener\DTOs\LinkData;
use App\Core\ShortLink\Services\LinkShortener\LinkShortener;
use App\Core\ShortLink\Utilities\DomainUtility;
use App\Modules\CMS\Entities\Hook;
use Illuminate\Contracts\Queue\ShouldQueue;

class CreateShortLinkForHookFile implements ShouldQueue
{
    public function __construct(
        private readonly LinkShortener $shortener
    ) {}

    public function handle(BusinessEvent $event): void
    {
        if (!LinkShortener::isActive()) {
            return;
        }

        $hook            = $event->hook;
        $downloadBaseUrl = route('cms.hook.download', $hook->id);
        $downloadUrl     = sprintf('%s?utm_campaign=%s', $downloadBaseUrl, $hook?->downloadShortUrl?->slug);
        $shortLink       = ShortLink::query()
            ->where('entity_type', $hook->getMorphClass())
            ->where('entity_id', $hook->id)
            ->where('url', $downloadUrl)
            ->first()
        ;

        if ($shortLink) {
            return;
        }

        $data = $this->prepareData($downloadBaseUrl, $hook);

        if ($this->updateExistingShortLink($downloadBaseUrl, $data, $hook)) {
            return;
        }

        $this->createNewShortLink($data, $hook);
    }

    private function prepareData(string $downloadUrl, Hook $hook): LinkData
    {
        $defaultDomain = DomainUtility::getDefault();

        return (new LinkData($downloadUrl))
            ->setEntityType($hook->getMorphClass())
            ->setEntityId($hook->getKey())
            ->setDomainId($defaultDomain?->id)
        ;
    }

    private function updateExistingShortLink(string $downloadBaseUrl, LinkData $data, Hook $hook): bool
    {
        $shortLink = ShortLink::query()
            ->where('entity_type', $hook->getMorphClass())
            ->where('entity_id', $hook->id)
            ->where('url', 'LIKE', "%{$downloadBaseUrl}%")
            ->first()
        ;

        if ($shortLink) {
            $this->shortener->update($shortLink, $data);
            $hook->update([
                'download_short_url' => $shortLink->short_url,
            ]);

            return true;
        }

        return false;
    }

    private function createNewShortLink(LinkData $data, Hook $hook): bool
    {
        $shortLink = $this->shortener->create($data);

        return $hook->update([
            'download_short_url' => $shortLink->short_url,
        ]);
    }
}
