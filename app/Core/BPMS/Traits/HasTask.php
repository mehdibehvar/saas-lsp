<?php

namespace App\Core\BPMS\Traits;

use App\Core\BPMS\Entities\Task;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Nwidart\Modules\Collection;

/**
 * @property-read Collection|Task[] $tasks
 * @property-read Collection|Task[] $tasksToFollow
 */
trait HasTask
{
    public function tasksToFollow(): HasMany
    {
        return $this->hasMany(Task::class, 'owner_id');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class, 'user_id');
    }
}
