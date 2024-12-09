<?php

namespace App\Core\BPMS\Excel;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class WorkflowExportExcel implements FromArray, WithHeadings, ShouldAutoSize, WithTitle, WithColumnFormatting
{
    use Exportable;

    private array $collection = [];
    private array $columns = [];
    private array $persianColumns = [
        'mobile' => 'موبایل',
        'full_name' => 'نام کاربر',
        'email' => 'ایمیل',
        'owner_name' => 'مسئول تسک',
        'followup_count' => 'تعداد پیگیری',
        'last_followup_date' => 'تاریخ آخرین پیگیری',
        'state_name' => 'مرحله',
        'entity_name' => 'محصول',
    ];

    public function array(): array
    {
        $data = [];

        foreach ($this->collection as $collection) {
            $data[] = $this->transferData($collection);
        }

        return $data;
    }

    public function headings(): array
    {
        $heading = [];
        foreach ($this->columns as $column) {
            $heading[] = $this->persianColumns[$column];
        }

        return $heading;
    }

    public function title(): string
    {
        $date = verta()->format('Y-m-d H');
        return "تسک‌های فرایند$date";
    }

    public function columnFormats(): array
    {
        return [
            'A' => NumberFormat::FORMAT_TEXT
        ];
    }

    public function setColumns(array $columns): self
    {
        $this->columns = $columns;

        return $this;
    }

    public function setCollection(array $collection): self
    {
        $this->collection = $collection;

        return $this;
    }

    private function transferData(object $collection): array
    {
        $data = [];
        foreach ($this->columns as $column) {
            $method = str($column)->camel()->value();
            $value = method_exists($this, $method) ?
                $this->{$method}($collection) :
                $collection->{$column};

            $data[$column] = $value;
        }

        return $data;
    }

    private function ownerName(object $collection): ?string
    {
        return $collection?->owner?->full_name;
    }

    private function stateName(object $collection): ?string
    {
        return $collection?->state?->name_fa;
    }


    private function entityName(object $collection): ?string
    {
        return $collection?->entity?->title;
    }

    private function lastFollowupDate(object $collection): string
    {
        return verta($collection->last_followup_date)->format('Y-m-d H:i:s');
    }
}