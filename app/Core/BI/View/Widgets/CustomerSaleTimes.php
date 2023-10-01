<?php

namespace App\Core\BI\View\Widgets;

use App\Core\General\Services\ResponseFactory\WebResponse;
use Illuminate\View\Component;

class CustomerSaleTimes extends Component
{
    public function render()
    {
        return WebResponse::view('modules.dashboard.widgets.customer-sale-times');
    }
}
