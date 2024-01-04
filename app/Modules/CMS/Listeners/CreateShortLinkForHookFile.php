<?php

namespace App\Modules\CMS\Listeners;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\ShortLink\Entities\ShortLink;
use App\Core\ShortLink\Services\LinkShortener\DTOs\LinkData;
use App\Core\ShortLink\Services\LinkShortener\LinkShortener;
use App\Core\ShortLink\Utilities\DomainUtility;
use App\Core\ShortLink\Utilities\EventsUtility;
use App\Modules\CMS\Entities\Hook;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Storage;

class CreateShortLinkForHookFile implements ShouldQueue
{
    public function __construct(private readonly LinkShortener $shortener)
    {
    }

    public function handle(BusinessEvent $event): void
    {
        if (!LinkShortener::isActive()) {
            return;
        }

        /** @var Hook $hook * */
        $hook = $event->hook;

        $defaultDomain = DomainUtility::getDefault();
        $url = Storage::url($hook->file);
        $shortLinkExists = ShortLink::query()->where('url', $url)->exists();
        if ($shortLinkExists) {
            return;
        }

        $data = (new LinkData($url))
            ->setEntityType($hook->getMorphClass())
            ->setEntityId($hook->getKey())
            ->setDomainId($defaultDomain?->id);

        $shortLink = $this->shortener->createAndSkipDuplicateSlug($data);

        $hook->update([
            'download_short_url' => $shortLink->url,
        ]);
    }
}
