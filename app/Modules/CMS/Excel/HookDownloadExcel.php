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

namespace App\Modules\CMS\Excel;

use App\Modules\CMS\Entities\Hook;
use App\Modules\CMS\Entities\HookDownload;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class HookDownloadExcel implements FromCollection, WithHeadings, ShouldAutoSize, WithTitle, WithStyles
{
    private array $columns = [
        'id',
        'hook_id',
        'user_id',
        'new_user',
        'name',
        'email',
        'mobile',
        'count',
        'referrers',
        'created_at',
        'updated_at',
    ];

    private array $persianColumns = [
        'id'         => 'آیدی',
        'hook_id'    => 'اسلاگ هوک',
        'user_id'    => 'آیدی کاربر',
        'new_user'   => 'به واسطه این هوک عضو شده است',
        'name'       => 'نام',
        'email'      => 'ایمیل',
        'mobile'     => 'شماره موبایل',
        'count'      => 'تعداد دانلود',
        'referrers'  => 'لاگ دانلود ها',
        'created_at' => 'زمان اولین دانلود',
        'updated_at' => 'زمان آخرین دانلود',
    ];

    public function __construct(
        private Hook $hook
    ) {}

    public function collection()
    {
        return HookDownload::query()
            ->with(['hook'])
            ->where('hook_id', $this->hook->id)
            ->get($this->getColumns())
            ->map(function ($hookDownload) {
                return $this->generateHookDownloadData($hookDownload);
            })
        ;
    }

    public function headings(): array
    {
        $heading = [];
        foreach ($this->getColumns() as $column) {
            $heading[] = $this->persianColumns[$column];
        }

        return $heading;
    }

    public function styles(Worksheet $sheet)
    {
        $sheet
            ->getStyle('A1:K1')
            ->getFill()
            ->setFillType('solid')
            ->getStartColor()
            ->setARGB('CCCCCC')
        ;

        $sheet->setRightToLeft(true);

        $sheet
            ->getStyle('A:K')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER)
        ;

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
        return 'لاگ دانلود هوک';
    }

    public function setColumns(array $columns): self
    {
        $this->columns = $columns;

        return $this;
    }

    public function getColumns(): array
    {
        return $this->columns;
    }

    /*
     * If columns of the given collection needs to be edited, like created at that
     * should be converted to persian format, this method will look up
     * for a method named exactly like the column name in this class
     * and will pass the value to the method to convert it, but if there is not any
     * method for the column, the actual value of the column will be returned.
     * */
    public function generateHookDownloadData(HookDownload $hookDownload): array
    {
        $data = [];

        foreach ($this->getColumns() as $column) {
            $data[$column] = method_exists($this, Str::camel($column))
                ? $this->{Str::camel($column)}($hookDownload)
                : $hookDownload->{$column};
        }

        return $data;
    }

    private function referrers(HookDownload $hookDownload): string
    {
        $referrers          = $hookDownload->referrers;
        $formattedReferrers = '';
        foreach ($referrers as $referrer) {
            $formattedReferrers .= sprintf("page: %s\ndate: %s\n-------\n", $referrer['page'], $referrer['date']);
        }

        return $formattedReferrers;
    }

    private function newUser(HookDownload $hookDownload): string
    {
        return 1 === $hookDownload->new_user ? 'بله' : 'خیر';
    }

    private function createdAt(HookDownload $hookDownload): string
    {
        return verta($hookDownload->created_at)->format('%d %B Y ساعت H:i');
    }

    private function updatedAt(HookDownload $hookDownload): string
    {
        return verta($hookDownload->updated_at)->format('%d %B Y ساعت H:i');
    }

    private function hookId(HookDownload $hookDownload): string
    {
        return $hookDownload->hook->slug;
    }
}
