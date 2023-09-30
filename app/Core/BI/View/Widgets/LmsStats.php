<?php

namespace App\Core\BI\View\Widgets;

use App\Core\General\Services\ResponseFactory\WebResponse;
use Illuminate\View\Component;

class LmsStats extends Component
{
    public function render()
    {
        return WebResponse::view('modules.dashboard.widgets.lms-stats');
    }
}
