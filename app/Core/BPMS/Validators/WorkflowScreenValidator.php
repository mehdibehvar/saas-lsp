<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\BPMS\Validators;

use App\Core\General\Contracts\EntityValidator;

class WorkflowScreenValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'failureReason' => 'nullable|exists:bpms_workflow_failure_reasons,id',
        ];
    }

    public function hasCustomError(): bool
    {
        $dateRange = $this->get('date_range');
        if (!empty($dateRange)) {
            $dateRange = explode(',', $dateRange);
            if (!isset($dateRange[0]) || !isset($dateRange[1])) {
                $this->setError('فیلتر اعمال شده معتبر نمی باشد.');

                return true;
            }
        }

        $entityType = $this->get('entity_type');
        if (!empty($entityType)) {
            if (!\in_array($entityType, ['lms_products', 'shop_products', 'hlms_courses', 'survey_items'], true)) {
                $this->setError('فیلتر اعمال شده معتبر نمی باشد.');

                return true;
            }
        }

        return false;
    }
}
