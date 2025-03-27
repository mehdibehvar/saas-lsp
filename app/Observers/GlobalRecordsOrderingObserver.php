<?php

namespace App\Observers;

use App\Services\SortOrder\Contracts\SortableEntity;
use Illuminate\Database\Eloquent\Model;

class GlobalRecordsOrderingObserver
{
    public function deleted(Model $model): void
    {
        if ($model instanceof SortableEntity){
            $model->reorderItemsAfterPosition();
        }
    }
}
