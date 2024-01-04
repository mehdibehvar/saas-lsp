<?php

namespace App\Modules\CMS\Excel;

use App\Modules\CMS\Entities\Hook;
use App\Modules\CMS\Entities\HookDownload;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Color;

class HookDownloadExcel implements FromCollection, WithHeadings, ShouldAutoSize, WithTitle, WithStyles
{
    public function __construct(private Hook $hook)
    {
    }

    public function collection()
    {
        return HookDownload::query()
            ->where('hook_id', $this->hook->id)
            ->get()
            ->each(function ($hookDownload){
                $hookDownload->hook_id = $this->hook->slug;
                $hookDownload->created_at = verta($hookDownload->created_at)->format('Y-n-j H:i');
                $hookDownload->updated_at = verta($hookDownload->updated_at)->format('Y-n-j H:i');
            });
    }

    public function headings(): array
    {
        return [
            'آیدی',
            'اسلاگ هوک',
            'آیدی کاربر',
            'به واسطه این هوک عوض شده است',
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
        $backgroundColor = new Color('CCCCCC');

//        $sheet->getStyle('A1:K1')->getFont()->setBold(true)->setSize(16)->setColor($backgroundColor);
        $sheet
            ->getStyle('A1:K1')
            ->getFill()
            ->setFillType('solid')
            ->getStartColor()
            ->setARGB('CCCCCC');

        $sheet->setRightToLeft(true);

        $sheet
            ->getStyle('A:K')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);

        return [
            1 => [
                'font' => ['size' => 12],
            ],
        ];
    }

    public function title(): string
    {
        return 'لاگ دانلود هوک';
    }
}
