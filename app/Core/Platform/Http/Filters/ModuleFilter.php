<?php

namespace App\Core\Platform\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Core\Platform\Entities\Platform;
use App\Core\Platform\Enums\PlatformType;

class ModuleFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Platform::query()
            ->with(['children', 'parent'])
            ->where('type', '=', PlatformType::Module->value)
            ->whereNull('parent_id');
    }
}
