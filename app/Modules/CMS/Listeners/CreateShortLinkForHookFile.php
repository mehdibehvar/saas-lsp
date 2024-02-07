<?php

declare(strict_types=1);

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
    ) {
    }

    public function handle(BusinessEvent $event): void
    {
        if (! LinkShortener::isActive()) {
            return;
        }

        /** @var Hook $hook * */
        $hook = $event->hook;
        $defaultDomain = DomainUtility::getDefault();
        $downloadBaseUrl = route('cms.hook.download', $hook->id);
        $downloadUrl = sprintf('%s?utm_campaign=%s', $downloadBaseUrl, $hook?->downloadShortUrl?->slug);
        $shortLink = ShortLink::query()->where('url', $downloadUrl)->first();
        if ($shortLink) {
            return;
        }

        $data = (new LinkData($downloadUrl))
            ->setEntityType($hook->getMorphClass())
            ->setEntityId($hook->getKey())
            ->setDomainId($defaultDomain?->id);

        $shortLink = ShortLink::query()->where('url', $downloadBaseUrl)->first();
        if($shortLink){
            $shortLink = $this->shortener->update($shortLink, $data);
            $hook->update([
                'download_short_url' => $shortLink->short_url,
            ]);

            return;
        }

        $shortLink = $this->shortener->create($data);
        if (! $shortLink) {
            return;
        }
        $hook->update([
            'download_short_url' => $shortLink->short_url,
        ]);
    }
}
