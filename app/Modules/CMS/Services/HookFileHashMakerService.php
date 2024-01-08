<?php

namespace App\Modules\CMS\Services;

use App\Core\Platform\Entities\Setting;
use App\Modules\CMS\Entities\HookDownload;
use Hashids\Hashids;

class HookFileHashMakerService
{
    private string $salt;
    private Hashids $hashids;

    public function __construct()
    {
        $panelUrl = Setting::query()->where('key', 'panel_url')->first()->value;
        $this->salt = sprintf("%s%s", $panelUrl, config('cms.hash-key'));
        $this->hashids = new Hashids($this->salt, 4);
    }

    public function makeUrl(HookDownload $hookDownload): string
    {
        $hook = $hookDownload->hook;
        $hash = $this->hashids->encode($hookDownload->id);

        return sprintf("%s?h=%s", $hook->download_short_url, $hash);
    }

    public function decode(string $hash): ?array
    {
        return $this->hashids->decode($hash);
    }
}
