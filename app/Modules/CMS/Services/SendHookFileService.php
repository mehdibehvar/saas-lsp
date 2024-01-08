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

namespace App\Modules\CMS\Services;

use App\Core\ShortLink\Services\LinkShortener\LinkShortener;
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

    private HookFileHashMakerService $hashMaker;

    public function __construct(
        private SendHookFileDTO $sendHookFileDTO,
    ) {
        $this->hookDownloadRepo = resolve(HookDownloadRepository::class);
        $this->shortener        = resolve(LinkShortener::class);
        $this->hashMaker        = new HookFileHashMakerService();
    }

    public function sendFileLink(): bool
    {
        $downloadedHookFile = $this->findHookDownloadFile();

        if ($downloadedHookFile) {
            $this->updateHookDownloadReferrer($downloadedHookFile);

            $hashFileRoute = $this->hashMaker->makeUrl($downloadedHookFile);

            event(new HookDownloadCreated($downloadedHookFile, $hashFileRoute));

            return true;
        }

        $hookDownload = $this->createNewHookDownloadFile();

        $hashFileRoute = $this->hashMaker->makeUrl($hookDownload);

        event(new HookDownloadCreated($hookDownload, $hashFileRoute));

        return true;
    }

    public function getFileLink(): string
    {
        $downloadedHookFile = $this->findHookDownloadFile();
        if ($downloadedHookFile) {
            $this->updateHookDownloadReferrer($downloadedHookFile);

            return $this->hashMaker->makeUrl($downloadedHookFile);
        }

        $hookDownload = $this->createNewHookDownloadFile();

        return $this->hashMaker->makeUrl($hookDownload);
    }

    private function findHookDownloadFile(): ?HookDownload
    {
        return $this->hookDownloadRepo
            ->pushCriteria(resolve(WhereCriteria::class, [
                'column' => 'hook_id',
                'value'  => $this->sendHookFileDTO->getHookId(),
            ]))
            ->pushCriteria(resolve(WhereCriteria::class, [
                'column' => 'user_id',
                'value'  => $this->sendHookFileDTO->getUserId(),
            ]))
            ->pushCriteria(resolve(WhereCriteria::class, [
                'column' => 'mobile',
                'value'  => $this->sendHookFileDTO->getMobile(),
            ]))
            ->pushCriteria(resolve(WhereCriteria::class, [
                'column' => 'email',
                'value'  => $this->sendHookFileDTO->getEmail(),
            ]))
            ->first()
        ;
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
            'hook_id'   => $this->sendHookFileDTO->getHookId(),
            'user_id'   => $this->sendHookFileDTO->getUserId(),
            'new_user'  => $this->sendHookFileDTO->isNewUser(),
            'name'      => $this->sendHookFileDTO->getFullName(),
            'email'     => $this->sendHookFileDTO->getEmail(),
            'mobile'    => $this->sendHookFileDTO->getMobile(),
            'referrers' => [
                [
                    'page' => $this->sendHookFileDTO->getPage(),
                    'date' => Carbon::now()->format('Y-m-d H:i:s'),
                ],
            ],
        ]);
    }
}
