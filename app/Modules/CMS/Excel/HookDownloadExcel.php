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
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class HookDownloadExcel implements FromCollection, WithHeadings, ShouldAutoSize, WithTitle, WithStyles
{
    public function __construct(
        private Hook $hook
    ) {
    }

    public function collection()
    {
        return HookDownload::query()
            ->with(['hook'])
            ->where('hook_id', $this->hook->id)
            ->get()
            ->map(function ($hookDownload) {
                return [
                    'id'         => $hookDownload->id,
                    'hook_slug'  => $hookDownload->hook->slug,
                    'user_id'    => $hookDownload->user_id,
                    'new_user'   => 1 === $hookDownload->new_user ? 'بله' : 'خیر',
                    'name'       => $hookDownload->name,
                    'email'      => $hookDownload->email,
                    'mobile'     => $hookDownload->mobile,
                    'count'      => $hookDownload->count,
                    'referrers'  => $this->formatReferrers($hookDownload->referrers),
                    'created_at' => verta($hookDownload->created_at)->format('%d %B Y ساعت H:i'),
                    'updated_at' => verta($hookDownload->updated_at)->format('%d %B Y ساعت H:i'),
                ];
            })
        ;
    }

    public function headings(): array
    {
        return [
            'آیدی',
            'اسلاگ هوک',
            'آیدی کاربر',
            'به واسطه این هوک عضو شده است',
            'نام',
            'ایمیل',
            'شماره موبایل',
            'تعداد دانلود',
            'لاگ دانلود ها',
            'زمان اولین دانلود',
            'زمان آخرین دانلود',
        ];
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

    private function formatReferrers(array $referrers): string
    {
        $formattedReferrers = '';
        foreach ($referrers as $referrer) {
            $formattedReferrers .= sprintf("page: %s\ndate: %s\n-------\n", $referrer['page'], $referrer['date']);
        }

        return $formattedReferrers;
    }
}
