<?php

namespace App\Observers;

use App\Services\SortOrder\Contracts\SortableEntity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GlobalRecordsOrderingObserver
{
    public function deleted(Model $model): void
    {
        if ($model instanceof SortableEntity) {
            $model->reorderItemsAfterPosition();
        }
    }

    public function created(Model $model): void
    {
        if ($model instanceof SortableEntity) {
            $lastPosition = $model->findLastSortPosition();

            $model->fresh()->update([
                $model->sortingColumnName() => $lastPosition
            ]);
        }
    }
}
