<?php

namespace App\Modules\CMS\Services;

use App\Modules\CMS\Entities\Hook;
use Illuminate\Support\Facades\Storage;

class HookCacheDownloadFileService
{
    private string $cacheFilePath;
    private int $expireDays;

    public function __construct(private readonly Hook $hook)
    {
        $this->cacheFilePath = config('cms.hook-download-file-cache-path');
        $this->expireDays = (int)setting('hook_file_expire_days');
    }

    public function create(): string
    {
        if($this->cacheDownloadFileExists()){
            $this->removeCacheDownloadFile();
        }

        return $this->createCacheDownloadFile();
    }

    public function update()
    {

    }

    public function getCacheFilePath(): string
    {
        return $this->cacheFilePath;
    }

    public function setCacheFilePath(string $cacheFilePath): self
    {
        $this->cacheFilePath = $cacheFilePath;

        return $this;
    }

    public function getExpireDays(): int
    {
        return $this->expireDays;
    }

    public function setExpireDays(int $expireDays): self
    {
        $this->expireDays = $expireDays;

        return $this;
    }

    private function cacheDownloadFileExists(): bool
    {
        return Storage::exists($this->fullHookCachePath());
    }

    private function removeCacheDownloadFile(): bool
    {
        return Storage::delete($this->fullHookCachePath());
    }

    private function fullHookCachePath(): string
    {
        return sprintf("%s/%s/%s", $this->cacheFilePath, $this->hook->slug, $this->hook->file);
    }

    private function createCacheDownloadFile()
    {

    }
}
