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

namespace App\Core\BI\Services\Widgets;

use App\Core\BI\Services\Enums\ColorEnum;
use App\Core\BI\Services\Types\Card;
use App\Core\BI\Services\Types\Structure;
use App\Modules\Accounting\Entities\AccountingDocument;
use App\Modules\Accounting\Entities\AccountingRecord;
use App\Modules\LMS\Product\Entities\Product;

class TeacherSalesBoxesWidget extends BaseWidget
{
    public function structure(): Structure
    {
        return (new Structure($this))
            ->make('card', 'card')
        ;
    }

    public function card(): Card
    {
        $productIds = $this->getProductIds($this->request->course);

        list($accountDocumentCount, $accountProductCount) = $this->getAccountDocumentCount($productIds);

        $saleTotal = $this->getSaleTotal();

        return (new Card())
            ->addCard(
                "{$accountDocumentCount} سند درآمد",
                [
                    "برای {$accountProductCount} دوره",
                ],
                ColorEnum::Primary,
                'si-dollar-circle-r'
            )
            ->addCard(
                summary_nice_price($saleTotal) . ' درآمد کل',
                [
                    '- تومان پرداخت شده',
                ],
                ColorEnum::Success,
                'si-comments-2-r',
            )
            ->addCard(
                '- انصرافی',
                [
                    '(نرخ -)',
                ],
                ColorEnum::Warning,
                'si-alert-octagon-r',
            )
            ->addCard(
                '- تومان درآمد کنونی',
                [
                    '- تومان قابل برداشت',
                ],
                ColorEnum::Danger,
                'si-user-arrow-bottom-r'
            )
        ;
    }

    private function getProductIds(int $courseId = null): array
    {
        $query = Product::query()
            ->where(
                fn ($query) => $query
                    ->whereJsonContains('teachers', [
                        'id' => (string) $this->user->id,
                    ])
                    ->orWhereJsonContains('teachers', [
                        'id' => $this->user->id,
                    ])
            )
        ;

        if ($courseId) {
            $query->where('id', $courseId);
        }

        return $query->get(['id'])
            ->pluck('id')
            ->toArray()
        ;
    }

    private function getAccountDocumentCount(array $productIds): array
    {
        $accountDocument = AccountingDocument::query()
            ->selectRaw('COUNT(id) as value, entity_id')
            ->where('entity_type', 'lms_products')
            ->whereIn('entity_id', $productIds)
            ->whereHas(
                'records',
                fn ($query) => $query
                    ->where('account_id', 30)
                    ->where('entity_type', 'users')
                    ->where('entity_id', $this->user->id)
            )
            ->groupBy(['entity_id', 'entity_type'])
            ->get()
        ;

        return [$accountDocument->pluck('value')->sum(), $accountDocument->count()];
    }

    private function getSaleTotal(): int
    {
        return (int)AccountingRecord::query()
            ->where('entity_type', 'users')
            ->where('entity_id', $this->user->id)
            ->where('account_id', 30)
            ->sum('creditor_amount');
    }
}
