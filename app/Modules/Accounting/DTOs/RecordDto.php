<?php

namespace App\Modules\Accounting\DTOs;

use App\Modules\Accounting\Entities\AccountingDocument;
use Carbon\Carbon;

class RecordDto
{
    public ?Carbon $paymentAt = null;

    public ?string $entityType = null;

    public ?int $entityId = null;

    public ?string $description = null;

    public function __construct(
        public AccountingDocument $document,
        public int                $accountId,
        public float              $creditorAmount,
        public float              $debtorAmount,
    ) {
    }
}
