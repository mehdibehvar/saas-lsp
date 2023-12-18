<?php

namespace App\Core\Notify\Traits;

use App\Core\Notify\Entities\LaravelNotification;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Notifications\Notifiable as BaseNotifiable;

trait Notifiable
{
    use BaseNotifiable;

    public function notifications(): MorphMany
    {
        return $this->morphMany(LaravelNotification::class, 'notifiable')
            ->orderBy('created_at', 'desc');
    }
}
