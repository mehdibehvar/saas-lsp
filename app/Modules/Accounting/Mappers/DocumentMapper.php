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

use App\Modules\Accounting\DTOs\DocumentDto;
use App\Modules\Accounting\Entities\AccountingDocument;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Enums\PaymentStatus;

class DocumentMapper
{
    public static function entityMap(AccountingDocument $document, DocumentDto $data): AccountingDocument
    {
        $payment = self::getPaymentPaid($data);

        $document->doc_id       = self::newDocId();
        $document->user_id      = $data->user->id;
        $document->entity_type  = $data->item->entity->getMorphClass();
        $document->entity_id    = $data->item->entity->getKey();
        $document->payment_id   = $payment?->id;
        $document->sum_amount   = $data->amount;
        $document->type         = $data->type;
        $document->paid_at      = $payment?->verified_at;
        $document->description1 = $data->description1;
        $document->description2 = $data->description2;
        $document->created_at   = $payment?->verified_at;
        $document->updated_at   = $payment?->verified_at;

        return $document;
    }

    private static function getPaymentPaid(DocumentDto $data): ?Payment
    {
        return $data->item->cart->payments
            ->where('status', '=', PaymentStatus::PAID)
            ->first()
        ;
    }

    private static function newDocId()
    {
        return random_int(10000, 99999);
    }
}
