<?php

namespace App\Core\Switcher\Entities;

use App\Core\User\Entities\User;
use App\Models\BaseModel;
use App\Core\ActionLog\Enums\ActionLogType;
use App\Core\Switcher\Utilities\ParseUserAgent;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Switcher extends BaseModel
{
    public function entity(): MorphTo
    {
        return $this->morphTo('entity');
    }
}
