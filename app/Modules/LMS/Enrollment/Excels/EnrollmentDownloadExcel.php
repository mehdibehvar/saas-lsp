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

namespace App\Modules\LMS\Enrollment\Excels;

use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Repositories\EnrollmentRepository;
use App\Modules\LMS\Product\Entities\Product as LmsProduct;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class EnrollmentDownloadExcel implements FromCollection, WithHeadings, ShouldAutoSize, WithTitle, WithStyles, WithStrictNullComparison
{
    private array $defaultColumns = [
        'id',
        'user_id',
        'real_name',
        'email',
        'mobile',
        'progress_percent',
        'pay_amount',
        'created_at',
    ];

    private array $persianColumns = [
        'id' => 'شناسه',
        'user_id' => 'آیدی کاربر',
        'real_name' => 'نام',
        'email' => 'ایمیل',
        'mobile' => 'شماره موبایل',
        'progress_percent' => 'درصد پیشرفت',
        'pay_amount' => 'مبلغ پرداختی',
        'created_at' => 'تاریخ ثبت نام',
    ];

    private array $columns;

    public function __construct(
        private Request $request
    )
    {
        $this->columns = $this->request->get('columns', $this->defaultColumns);
    }

    public function collection()
    {
        //$repository       = app(EnrollmentRepository::class);
        $repository = Enrollment::query();
        $enrollmentsQuery = $repository->with(['user'])
            ->where('entity_type', $this->request->get('entity_type', with(new LmsProduct())->getTable()))
            ->whereHas('entity', fn($query) => $query->where('id', $this->request->get('entity_id')));

        $enrollmentsQuery = $this->applyFilters($enrollmentsQuery);

        $enrollments = $enrollmentsQuery->get();

        return $this->formatData($enrollments);
    }

    public function headings(): array
    {
        return array_map(fn($column) => $this->persianColumns[$column], $this->columns);
    }

    public function styles(Worksheet $sheet): array
    {
        $sheet->getStyle('A1:K1')
            ->getFill()
            ->setFillType('solid')
            ->getStartColor()
            ->setARGB('CCCCCC');

        $sheet->setRightToLeft(true);

        $sheet->getStyle('A:K')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);

        return [
            1 => [
                'font' => [
                    'size' => 12,
                ],
            ],
        ];
    }

    public function title(): string
    {
        return 'خروجی اطلاعات دوره';
    }

    private function applyFilters($query)
    {
        if ($this->request->filled('progress_percent')) {
            $query->where('progress_percent', '>=', $this->request->get('progress_percent'));
        }

        if ($this->request->filled('pay_amount')) {
            $query->where('pay_amount', '>=', $this->request->get('pay_amount'));
        }

        if ($this->request->filled('starts_at')) {
            $query->where('created_at', '>=', $this->request->get('starts_at'));
        }

        if ($this->request->filled('ends_at')) {
            $query->where('created_at', '<=', $this->request->get('ends_at'));
        }

        return $query;
    }

    private function formatData($enrollments)
    {
        $data = $enrollments->map(function ($enrollment) {
            $row = [];
            foreach ($this->columns as $column) {
                $row[$column] = \in_array($column, ['real_name', 'email', 'mobile'], true)
                    ? $enrollment->user->{$column}
                    : $enrollment->{$column};
            }

            return $row;
        });

        return collect($data);
    }

    public static function fileName(Request $request): string
    {
        $fileName = 'enrollments-';
        if ($request->filled('entity_id')) {
            $repository = app(EnrollmentRepository::class);
            $product = $repository->where('entity_type', $request->get('entity_type', with(new LmsProduct())->getTable()))
                ->whereHas('entity', function ($query) use ($request) {
                    return $query->where('id', $request->get('entity_id'));
                })->first();

            if (null !== $product){
                $fileName = $product->entity->slug . '-';
            }
        }
        $fileName .= !$request->filled('columns') ? 'full' :
            (count($request->get('columns')) == 2 ? implode('-', $request->get('columns')) :
                'cond');

        return $fileName;
    }
}
