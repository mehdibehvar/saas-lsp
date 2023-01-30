<?php

namespace App\Modules\OKB\Http\Controllers;

use App\Services\ResponseFactory\WebResponse;

class OKBSettingsController
{
    public function screen()
    {
        return WebResponse::appView('module.okb.setting');
    }
}
