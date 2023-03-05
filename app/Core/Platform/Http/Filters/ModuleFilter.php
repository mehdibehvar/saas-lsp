<?php

namespace App\Core\Platform\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Core\Platform\Entities\Platform;
use App\Core\Platform\Enums\PlatformType;
use Illuminate\Database\Eloquent\Builder;

class ModuleFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Platform::query();
    }

    public function byType(string $type = null): static
    {
        if (!empty($type))
            $this->query->where('type', $type);
        return $this;
    }

}
