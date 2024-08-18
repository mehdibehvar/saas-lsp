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
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;

class ImportBulkTasksValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'excel' => 'required|file|mimeTypes:' .
                'application/vnd.ms-office,' .
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,' .
                'application/vnd.ms-excel',
            'owners'              => 'required|array',
            'owners.*'            => 'numeric|exists:users,id',
            'dispatcher_duration' => 'required|integer',
            'product_id'          => 'required',
            'verify'              => 'required|in:on',
        ];
    }

    public function attributes(): array
    {
        return [
            'dispatcher_at'       => 'بازه زمانی توزیع',
            'owners'              => 'پیگیری کننده‌ها',
            'dispatcher_duration' => 'باره زمانی توزیع',
            'product_id'          => 'محصول مرتبط',
        ];
    }

    public function hasCustomError(): bool
    {
        if (!isset($this->requestData['product_id'])) {
            return false;
        }

        list($entityType, $entityId) = explode(',', $this->requestData['product_id']);

        $entity = EntitiesMap::getEntity($entityType, (int) $entityId);

        if ($entityId && $entityType && !$entity) {
            $this->setError('دوره انتخاب شده پیدا نشد');

            return true;
        }
        $this->requestData['entity_type'] = $entityType;
        $this->requestData['entity_id']   = $entityId;

        return false;
    }
}
