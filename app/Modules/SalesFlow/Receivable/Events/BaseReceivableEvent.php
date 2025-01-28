<?php

namespace App\Modules\SalesFlow\Receivable\Events;

use App\Core\General\Contracts\Events\BaseBusinessEvent;

abstract class BaseReceivableEvent extends BaseBusinessEvent
{
    public static function customVariables(): array
    {
        return array_merge(
            parent::customVariables(),
            [
                '#invoice.link#' => function (self $event) {
                    $entity = $event->invoice ?? $event->proforma ?? null;
                    if (null === $entity) {
                        return null;
                    }

                    return client_url("payment/invoice/{$entity->hash_id}");
                },
                '#invoice.number#' => function (self $event) {
                    $entity = $event->invoice ?? $event->proforma ?? null;

                    return $entity?->hash_id;
                },
                '#invoice.approver_name#' => function (self $event) {
                    $entity = $event->invoice ?? $event->proforma ?? null;

                    return $entity?->checker->full_name ?? null;
                },
                '#invoice.creator_name#' => function (self $event) {
                    $entity = $event->invoice ?? $event->proforma ?? null;

                    return $entity?->creator->full_name  ?? null;
                },
            ]
        );
    }
}
