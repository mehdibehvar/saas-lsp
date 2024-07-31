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

namespace App\Modules\Accounting\Mappers;

use App\Modules\Accounting\DTOs\RecordDto;
use App\Modules\Accounting\Entities\AccountingRecord;

class RecordMapper
{
    public static function entityMap(AccountingRecord $record, RecordDto $data): AccountingRecord
    {
        $record->document_id     = $data->document->id;
        $record->account_id      = $data->accountId;
        $record->entity_type     = $data->entityType;
        $record->entity_id       = $data->entityId;
        $record->row_order       = $data->document->relations['documentOrder'] ?? 1;
        $record->creditor_amount = $data->creditorAmount;
        $record->debtor_amount   = $data->debtorAmount;
        $record->description     = $data->description;
        $record->created_at      = $data->paymentAt ?? now();
        $record->updated_at      = $data->paymentAt ?? now();

        $data->document->setRelation(
            'documentOrder',
            isset($data->document->relations['documentOrder']) ? ($data->document->relations['documentOrder'] + 1) : 2
        );

        return $record;
    }
}
