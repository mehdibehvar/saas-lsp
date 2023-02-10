<?php

namespace App\Modules\Platform\Http\Controllers;

use App\Core\General\Services\ResponseFactory\WebResponse;
use Illuminate\Routing\Controller;

class MonitoringController extends Controller
{
    public function manage()
    {
        return WebResponse::appView('module.platform.monitoring.manage');
    }
}
