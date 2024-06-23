<?php

namespace App\Modules\Accounting\Mappers;

use App\Modules\Accounting\DTOs\RecordDto;
use App\Modules\Accounting\Entities\AccountingRecord;

class RecordMapper
{
    public static function map(AccountingRecord $record, RecordDto $data): AccountingRecord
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

        $data->document->relations['documentOrder'] = isset($data->document->relations['documentOrder'])
            ? $data->document->relations['documentOrder'] + 1 : 2;

        return $record;
    }
}
