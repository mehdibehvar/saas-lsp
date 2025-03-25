<?php

declare(strict_types=1);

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

use App\Core\BI\Services\Contracts\WidgetFilterable;
use App\Core\BI\Services\Contracts\WidgetSelectable;
use App\Core\BI\Services\Contracts\WidgetTabable;
use App\Core\BI\Services\Enums\TableActionEnum;
use App\Core\BI\Services\Types\SelectFilter;
use App\Core\BI\Services\Types\Structure;
use App\Core\BI\Services\Types\Table;
use App\Modules\LMS\Product\Entities\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CourseStatusWidget extends BaseWidget implements WidgetTabable, WidgetFilterable, WidgetSelectable
{
    public function structure(): Structure
    {
        return (new Structure($this))
            ->make('table', 'table1', 'دوره‌های فعال')
            ->make('table', 'table2', 'دوره‌های آینده', false)
            ->make('table', 'table3', 'همه دوره‌ها', false);
    }

    public function table1(): Table
    {
        $products = $this->getProducts('active');

        return $this->makeTable($products, 'table1');
    }

    public function table2(): Table
    {
        $products = $this->getProducts('feature');

        return $this->makeTable($products, 'table2');
    }

    public function table3(): Table
    {
        $products = $this->getProducts();

        return $this->makeTable($products, 'table3');
    }

    public function selectOption(): SelectFilter
    {
        return new SelectFilter(
            name: 'product_id',
            url: safe_route('lms.product.api.admin.v3.product.index'),
            placeholder: 'جستجو...',
            valueKey: 'id',
            textKey: 'title',
            pathKey: 'result',
            totalKey: 'pagination.total'
        );
    }

    private function getProducts(?string $type = null): LengthAwarePaginator
    {
        $query = Product::query()
            ->withCount([
                'enrollments as enroll_count',
                'enrollments as active_enroll_count' => fn ($query) => $query->where('is_active', true),
                'enrollments as inactive_enroll_count' => fn ($query) => $query->where('is_active', false),
                'enrollments as canceled_enroll_count' => fn ($query) => $query->whereNotNull('refunded_at'),
            ])
            ->with('mainTeacherFaculty.media')
            ->latest();

        if ($type === 'active') {
            $query->where('is_on_sale', true);
        }
        if ($type === 'feature') {
            $query->where('is_on_sale', false)->where('starts_at', '>', now());
        }
        if ($this->request->product_id) {
            $query->where('id', $this->request->product_id);
        }
        if ($this->request->start_date) {
            $query->where('starts_at', '>=', $this->startDate);
        }
        if ($this->request->end_date) {
            $query->where('starts_at', '<=', $this->endDate);
        }

        return $query->paginate(30, [
            'id',
            'title',
            'cache',
            'enroll_count',
            'starts_at',
            'active_enroll_count',
            'inactive_enroll_count',
            'canceled_enroll_count',
        ]);
    }

    private function makeTable($products, $method): Table
    {
        $collection = [];
        foreach ($products as $product) {
            $hours = ceil($product->duration / 3600);
            $user = $product->mainTeacherFaculty->first();
            $collection[] = [
                TableActionEnum::Avatar->avatarColumn($user->avatar_url, $user->full_name, $product->title),
                "{$product->item_count} جلسه | {$hours} ساعت",
                verta($product->starts_at)->format('Y/m/d'),
                $product->enroll_count,
                $product->active_enroll_count,
                $product->inactive_enroll_count,
                $product->canceled_enroll_count,
            ];
        }

        $url = route('dashboard.widget', [
            'dashboard' => $this->dashboard, 'widget' => $this->widget, 'method' => $method,
        ]);

        return (new Table())
            ->setHead([
                'نام دوره',
                'محتوا',
                'تاریخ شروع',
                'کل دانشجویان',
                'فعال',
                'غیرفعال',
                'انصرافی',
            ])
            ->setBody($collection)
            ->paginate($products, $url);
    }
}
