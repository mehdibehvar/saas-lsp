<?php

namespace App\Core\BI\Services\Widgets;

use App\Core\BI\Services\Contracts\WidgetTabable;
use App\Core\BI\Services\Enums\TableActionEnum;
use App\Core\BI\Services\Types\Structure;
use App\Core\BI\Services\Types\Table;
use App\Modules\LMS\Faculty\Enums\FacultyType;
use App\Modules\LMS\Product\Entities\Product;

class TeacherCoursesWidget extends BaseWidget implements WidgetTabable
{
    public function structure(): Structure
    {
        return (new Structure($this))
            ->make('table', 'table', 'مدیریت دوره‌های من');
    }

    public function table(): Table
    {
        $products = Product::query()
            ->whereHas('userFaculty',
                fn ($query) => $query->where('user_id', $this->user->id)
                    ->where('lms_product_faculty.type', FacultyType::Teacher)
            )
            ->get(['id', 'title', 'slug', 'meta']);

        $collection = [];
        foreach ($products as $product) {
            $collection[] = [
                $product->title_short,
                TableActionEnum::Redirect->redirectColumn(
                    'si-edit-3-r',
                    route('lms.product.editor', $product->slug),
                    'ویرایش دوره'
                ),
                TableActionEnum::Redirect->redirectColumn(
                    'si-play',
                    $product->chapters_url,
                    'مشاهده دوره'
                )
            ];
        }

        return (new Table())
            ->setHead([
                'دوره',
                'ویرایش',
                'مشاهده',
            ])
            ->setBody($collection);
    }
}