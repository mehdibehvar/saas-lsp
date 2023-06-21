<?php

namespace App\Modules\Dashboard\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;

class WidgetPolicy
{
    public function manage()
    {
        return AccessResponse::allow();
    }
}
