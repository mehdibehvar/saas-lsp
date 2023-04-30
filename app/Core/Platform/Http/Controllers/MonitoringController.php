<?php

namespace App\Core\Platform\Http\Controllers;

use App\Core\General\Services\ResponseFactory\WebResponse;
use Illuminate\Routing\Controller;

class MonitoringController extends Controller
{
    public function management()
    {
        return WebResponse::appView('modules.core.platform.monitoring.manage');
    }
}
