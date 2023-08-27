<?php

namespace App\Modules\Dashboard\View\Widgets;

use App\Core\General\Services\ResponseFactory\WebResponse;
use Illuminate\View\Component;

class SupportSummary extends Component
{
    public function render()
    {
        return WebResponse::view('modules.dashboard.widgets.support-summary');
    }
}
