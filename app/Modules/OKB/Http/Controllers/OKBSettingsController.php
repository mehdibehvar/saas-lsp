<?php

namespace App\Modules\OKB\Http\Controllers;

use App\Core\General\Services\ResponseFactory\WebResponse;

class OKBSettingsController
{
    public function screen()
    {
        return WebResponse::appView('modules.okb.setting');
    }
}
