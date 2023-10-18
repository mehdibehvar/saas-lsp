<?php

namespace App\Core\BPMS\Validators;

use App\Core\General\Contracts\EntityValidator;

class WorkflowScreenValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'failureReason' => 'nullable|exists:bpms_workflow_failure_reasons,id'
        ];
    }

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
            if (!in_array($this->entityType, ['lms_products', 'shop_products', 'hlms_courses', 'survey_items'])) {
                $this->setError('فیلتر اعمال شده معتبر نمی باشد.');

                return true;
            }
        }

        return false;
    }
}
