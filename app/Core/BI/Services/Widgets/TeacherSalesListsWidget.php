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

use App\Core\BI\Services\Contracts\WidgetTabable;
use App\Core\BI\Services\Enums\ColorEnum;
use App\Core\BI\Services\Types\Listing;
use App\Core\BI\Services\Types\Structure;
use App\Core\General\Utilities\OrNull;
use App\Modules\Accounting\Entities\AccountingDocument;
use App\Modules\LMS\Product\Entities\Product;
use Carbon\Carbon;

class TeacherSalesListsWidget extends BaseWidget implements WidgetTabable
{
    public function structure(): Structure
    {
        return (new Structure($this))
            ->make('list', 'list', 'جزئیات درآمد من')
        ;
    }

    public function list(): Listing
    {
        $productIds = $this->getProductIds(OrNull::intOrNull($this->request->course));

        $search = $this->request->search;

        $accounting = AccountingDocument::query()
            ->select(['id', 'sum_amount', 'entity_type', 'entity_id', 'user_id', 'created_at'])
            ->where('entity_type', 'lms_products')
            ->whereIn('entity_id', $productIds)
            ->whereHas(
                'records',
                fn ($query) => $query
                    ->where('account_id', 30)
                    ->where('entity_type', 'users')
                    ->where('entity_id', $this->user->id)
            )
            ->with('entity:id,title,meta', 'user:id,real_name,display_name')
            ->whereHas('user', static fn ($query) => $query
                ->when(
                    $search,
                    static fn ($query) => $query
                        ->where('real_name', 'like', "%{$search}%")
                        ->orWhere('display_name', 'like', "%{$search}%")
                ))
            ->orderByDesc('created_at')
            ->simplePaginate(10)
        ;

        $list = (new Listing());

        foreach ($accounting as $account) {
            $list->makeRow(
                $list->makeImageColumn($account->entity->icon_multi_color, $account->entity->title_short),
                $list->makeTitleSubtitleColumn($account->user->full_name, $account->entity->title_short),
                $list->makeTextColumn(summary_nice_price($account->sum_amount)),
                $list->makeTitleSubtitleColumn(nice_date($account->created_at), Carbon::parse($account->created_at)->format('H:i')),
                $list->makeIconColumn('si-alert-circle', ColorEnum::Warning)
            );
        }

        $url = route('dashboard.widget', [
            'dashboard' => $this->dashboard,
            'widget'    => $this->widget,
            'method'    => 'list',
        ]);

        $list->paginate($accounting, $url);

        return $list;
    }

    private function getProductIds(?int $courseId = null): array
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

        if (null !== $courseId) {
            $query->where('id', $courseId);
        }

        return $query->get(['id'])
            ->pluck('id')
            ->toArray();
    }
}
