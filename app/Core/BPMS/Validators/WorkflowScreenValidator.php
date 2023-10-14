<?php

namespace App\Core\BPMS\Validators;

use App\Core\General\Contracts\EntityValidator;
use Illuminate\Support\Facades\Schema;

class WorkflowScreenValidator extends EntityValidator
{
    public function hasCustomError(): bool
    {
        $dateRange = $this->get('date_range');
        if (!empty($dateRange)) {
            $dateRange = explode('-', $dateRange);
            if (!isset($dateRange[0]) || !isset($dateRange[1])) {
                $this->setError('فیلتر اعمال شده معتبر نمی باشد.');

                return true;
            }
        }

        $entityType = $this->get('entity_type');
        if (!empty($entityType)) {
            if (!Schema::hasTable($this->get('entity_type'))) {
                $this->setError('فیلتر اعمال شده معتبر نمی باشد.');

                return true;
            }
        }

        return false;
    }
}
