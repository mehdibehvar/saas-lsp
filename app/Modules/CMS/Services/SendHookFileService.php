<?php

namespace App\Modules\CMS\Services;

use App\Core\ShortLink\Entities\ShortLink;
use App\Core\ShortLink\Services\LinkShortener\DTOs\LinkData;
use App\Core\ShortLink\Services\LinkShortener\LinkShortener;
use App\Core\ShortLink\Utilities\DomainUtility;
use App\Criteria\WhereCriteria;
use App\Modules\CMS\DTOs\SendHookFileDTO;
use App\Modules\CMS\Entities\HookDownload;
use App\Modules\CMS\Events\HookDownloads\HookDownloadCreated;
use App\Modules\CMS\Repositories\HookDownloadRepository;
use Illuminate\Support\Carbon;

class SendHookFileService
{
    private readonly HookDownloadRepository $hookDownloadRepo;
    private readonly LinkShortener $shortener;
    private HookFileHashMakerService $hookFileHashMakerService;

    public function __construct(
        private SendHookFileDTO          $sendHookFileDTO,
    )
    {
        $this->hookDownloadRepo = resolve(HookDownloadRepository::class);
        $this->shortener = resolve(LinkShortener::class);
        $this->hookFileHashMakerService = new HookFileHashMakerService();
    }

    public function sendFileLink(): bool
    {
        $downloadedHookFile = $this->findHookDownloadFile();

        if ($downloadedHookFile) {
            $this->updateHookDownloadReferrer($downloadedHookFile);

            $hashFileRoute = $this->hookFileHashMakerService->makeUrl($downloadedHookFile);

            event(new HookDownloadCreated($downloadedHookFile, $hashFileRoute));

            return true;
        }

        $hookDownload = $this->createNewHookDownloadFile();

        $hashFileRoute = $this->hookFileHashMakerService->makeUrl($hookDownload);

        event(new HookDownloadCreated($hookDownload, $hashFileRoute));

        return true;
    }

    public function getFileLink(): string
    {
        $downloadedHookFile = $this->findHookDownloadFile();
        if ($downloadedHookFile) {
            $this->updateHookDownloadReferrer($downloadedHookFile);

            $hashFileRoute = $this->hookFileHashMakerService->makeUrl($downloadedHookFile);

            return $this->createShortLink($downloadedHookFile, $hashFileRoute)->short_url;
        }

        $hookDownload = $this->createNewHookDownloadFile();

        $hashFileRoute = $this->hookFileHashMakerService->makeUrl($hookDownload);

        return $this->createShortLink($hookDownload, $hashFileRoute)->short_url;
    }


    private function findHookDownloadFile(): ?HookDownload
    {
        return $this->hookDownloadRepo
            ->pushCriteria(resolve(WhereCriteria::class, [
                'column' => 'hook_id',
                'value' => $this->sendHookFileDTO->getHookId(),
            ]))
            ->pushCriteria(resolve(WhereCriteria::class, [
                'column' => 'user_id',
                'value' => $this->sendHookFileDTO->getUserId(),
            ]))
            ->pushCriteria(resolve(WhereCriteria::class, [
                'column' => 'mobile',
                'value' => $this->sendHookFileDTO->getMobile(),
            ]))
            ->pushCriteria(resolve(WhereCriteria::class, [
                'column' => 'email',
                'value' => $this->sendHookFileDTO->getEmail(),
            ]))
            ->first();
    }

    private function updateHookDownloadReferrer(HookDownload $hookDownload): bool
    {
        $hookDownload->referrers = [
            'page' => $this->sendHookFileDTO->getPage(),
            'date' => Carbon::now()->format('Y-m-d H:i:s'),
        ];
        return $hookDownload->save();
    }

    private function createNewHookDownloadFile(): HookDownload
    {
        return $this->hookDownloadRepo->create([
            'hook_id' => $this->sendHookFileDTO->getHookId(),
            'user_id' => $this->sendHookFileDTO->getUserId(),
            'new_user' => $this->sendHookFileDTO->isNewUser(),
            'name' => $this->sendHookFileDTO->getFullName(),
            'email' => $this->sendHookFileDTO->getEmail(),
            'mobile' => $this->sendHookFileDTO->getMobile(),
            'referrers' => [
                [
                    'page' => $this->sendHookFileDTO->getPage(),
                    'date' => Carbon::now()->format('Y-m-d H:i:s'),
                ],
            ],
        ]);
    }

    private function createShortLink(HookDownload $hookDownload, $url): ShortLink
    {
        $defaultDomain = DomainUtility::getDefault();

        $data = (new LinkData($url))
            ->setEntityType('cms_hook_downloads')
            ->setEntityId($hookDownload->getKey())
            ->setDomainId($defaultDomain?->id);

        return $this->shortener->createAndSkipDuplicateSlug($data);
    }
}
