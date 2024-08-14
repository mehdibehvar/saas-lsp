<?php

namespace App\Core\BPMS\Excel;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class WorkflowExportExcel implements FromArray, WithHeadings, ShouldAutoSize, WithTitle
{
    use Exportable;

    private array $collection = [];
    private array $columns = [];
    private array $persianColumns = [
        'row' => 'ردیف',
        'mobile' => 'موبایل',
        'full_name' => 'نام کاربر',
        'email' => 'ایمیل',
        'followup_count' => 'تعداد پیگیری',
        'last_followup_date' => 'تاریخ آخرین پیگیری',
    ];

    public function array(): array
    {
        $data = [];

        foreach ($this->collection as $index => $collection) {
            $data[] = $this->transferData($index, $collection);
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

    public function setColumns(array $columns): self
    {
        array_unshift($columns, 'row');

        $this->columns = $columns;

        return $this;
    }

    public function setCollection(array $collection): self
    {
        $this->collection = $collection;

        return $this;
    }

    private function transferData(int $index, object $collection): array
    {
        $data = [];
        foreach ($this->columns as $column) {
            $method = str($column)->camel()->value();
            $value = method_exists($this, $method) ?
                $this->{$method}($index, $collection) :
                $collection->{$column};

            $data[$column] = $value;
        }

        return $data;
    }

    private function row(int $index, object $collection)
    {
        return $index + 1;
    }

    private function lastFollowupDate(int $index, object $collection)
    {
        return verta($collection->last_followup_date)->format('Y-m-d H:i:s');
    }
}