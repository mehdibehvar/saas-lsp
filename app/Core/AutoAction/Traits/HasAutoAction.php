<?php

namespace App\Core\AutoAction\Traits;

use App\Core\AutoAction\Entities\AutoAction;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Collection;

/**
* @property Collection|AutoAction[] $autoActions
*/
trait HasAutoAction
{
    public function autoActions(): MorphMany
    {
        return $this->morphMany(AutoAction::class, 'entity');
    }
}
