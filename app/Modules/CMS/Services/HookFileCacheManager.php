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

namespace App\Modules\CMS\Services;

use App\Core\Media\Enums\MediaCollectionEnum;
use App\Modules\CMS\Entities\Hook;
use GuzzleHttp\Client;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class HookFileCacheManager
{
    private string $cacheDirectoryPath;

    private int $expireDays;

    public function __construct(
        private readonly Hook $hook
    ) {
        $this->cacheDirectoryPath = config('cms.hook_download_directory_cache_path');
        $this->expireDays = (int) setting('hook_file_expire_days');
    }

    public function create(): string
    {
        if ($this->cacheDownloadFileExists()) {
            return $this->fullPath();
        }

        $this->createCacheDownloadFile();

        return $this->fullPath();
    }

    public function update(): string
    {
        if ($this->cacheDownloadFileExists()) {
            $this->removeCacheDownloadFile();
        }

        $this->createCacheDownloadFile();

        return $this->fullPath();
    }

    public function cacheDownloadFileExists(): bool
    {
        return file_exists($this->fullPath()) && Cache::get($this->cacheFileKey());
    }

    public function removeCacheDownloadFile(): bool
    {
        if ($this->cacheDownloadFileExists()) {
            unlink($this->fullPath());

            Cache::delete($this->cacheFileKey());

            return true;
        }

        return true;
    }

    public function fullPath(): string
    {
        $fileMedia = $this->hook->getFirstMedia(MediaCollectionEnum::ATTACHMENT->value);
        return sprintf('%s/%s/%s', $this->cacheDirectoryPath, $this->hook->slug, $fileMedia->file_name);
    }

    private function createCacheDownloadFile(): bool
    {
        $this->makeCacheDirectory();
//        $hookFileUrl = storage_url($this->hook->file);
        $hookFileUrl = $this->hook->getFirstMediaUrl(MediaCollectionEnum::ATTACHMENT->value);
        $guzzleClient = new Client();

        $response = $guzzleClient->get($hookFileUrl, [
            'sink' => $this->fullPath(),
        ]);

        if ($response->getStatusCode() !== Response::HTTP_OK) {
            return false;
        }

        Cache::put($this->cacheFileKey(), $this->fullPath(), Carbon::now()->addDays($this->expireDays));

        return true;
    }

    private function makeCacheDirectory(): bool
    {
        if (! is_dir(\dirname($this->fullPath()))) {
            mkdir(\dirname($this->fullPath()), 0o777, true);
        }

        return true;
    }

    private function cacheFileKey(): string
    {
        return sprintf('hook_%s_cache_file', $this->hook->id);
    }
}
