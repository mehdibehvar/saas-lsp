<?php

namespace App\Modules\CMS\Services;

use App\Core\General\Utilities\URLTools;
use App\Modules\CMS\Entities\Hook;
use App\Modules\CMS\Entities\HookUsage;

class HookCustomSignal
{
    public function __construct(private Hook $hook)
    {

    }

    public function view(int $value, ?string $url = null): bool
    {
        $this->hook->views += $value;
        $this->hook->save();

        if(is_null($url)){
            return false;
        }

        if (!URLTools::isUrl($url)) {
            return false;
        }

        if (HookUsage::hasUrl($this->hook->id, $url)) {
            return true;
        }

        HookUsage::query()->create([
            'hook_id' => $this->hook->id,
            'url' => $url,
        ]);

        return true;
    }
}
