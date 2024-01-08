<?php

namespace App\Modules\CMS\Services;

use App\Core\Platform\Entities\Setting;
use App\Modules\CMS\Entities\HookDownload;
use Hashids\Hashids;

class HookFileHashMakerService
{
    private string $salt;
    private string $downloadFileRoute;

    public function __construct()
    {
        $panelUrl = Setting::query()->where('key', 'panel_url')->first()->value;
        $this->salt = sprintf("%s%s", $panelUrl, config('cms.hash-key'));
        $this->downloadFileRoute = route('cms.hook.download');
    }

    public function makeUrl(HookDownload $hookDownload): string
    {
        $hashId = new Hashids($this->salt, 4);
        $hash = $hashId->encode($hookDownload->id);

        return sprintf("%s?h=%s", $this->downloadFileRoute, $hash);
    }

    public function decode(string $hash)
    {
        $hashId = new Hashids($this->salt, 4);

        return $hashId->decode($hash);
    }
}
