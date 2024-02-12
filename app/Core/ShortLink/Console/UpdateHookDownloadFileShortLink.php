<?php

namespace App\Core\ShortLink\Console;

use App\Core\ShortLink\Entities\ShortLink;
use App\Core\ShortLink\Services\LinkShortener\DTOs\LinkData;
use App\Core\ShortLink\Utilities\DomainUtility;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class UpdateHookDownloadFileShortLink extends BaseShortLinkRestoreCommand
{
    protected $signature = 'shortlink:update-hook-download-file';

    protected $description = 'Update short links of hook\'s download files';

    public function handle()
    {
        $this->info(' ');
        $this->info('Updating short links ...');
        $this->info(' ');

        $output          = new ConsoleOutput();
        $progressBar     = new ProgressBar($output);
        $shortLinksCount = ShortLink::query()
            ->where('entity_type', $this->hookMorphClass)
            ->where('url', 'LIKE', "%download%")
            ->count();

        $progressBar->start($shortLinksCount);

        ShortLink::query()
            ->with(['entity'])
            ->where('entity_type', $this->hookMorphClass)
            ->where('url', 'LIKE', "%download%")
            ->orderBy('id')
            ->chunk(10, function ($shortLinks) use ($progressBar): void {
                foreach ($shortLinks as $shortLink) {
                    $this->forceUpdate($shortLink);
                    $progressBar->advance();
                }
            })
        ;
    }

    protected function forceUpdate(ShortLink $shortLink): ?ShortLink
    {
        $data      = $this->prepareData($shortLink);
        $updatedShortLink = $this->updateShortLink($shortLink, $data);
        $shortLink->entity->update([
            'download_short_url' => $updatedShortLink->short_url,
        ]);

        return $updatedShortLink;
    }

    protected function prepareData(ShortLink $shortLink): LinkData
    {
        $defaultDomain = DomainUtility::getDefault();

        return (new LinkData($shortLink->url))
            ->setSlug($shortLink->slug)
            ->setEntityType($this->hookMorphClass)
            ->setEntityId($shortLink->entity->getKey())
            ->setDomainId($defaultDomain?->id)
            ;
    }
}
