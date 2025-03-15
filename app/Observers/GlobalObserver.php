<?php

namespace App\Observers;

use App\Services\SortOrder\Contracts\Sortable;
use Illuminate\Database\Eloquent\Model;

class GlobalObserver
{
    public function deleted(Model $model): void
    {
        if ($model instanceof Sortable){
            $model->reorderItemsAfterPosition();
        }
    }
}
