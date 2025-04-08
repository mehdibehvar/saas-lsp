<?php

namespace App\Core\User\Console;

use App\Core\General\Utilities\DateTime;

class ImportDidarUsersCommand extends ImportUsersCommand
{
    protected $signature = 'import:didar-users {file : Path to JSON or Excel file} {--ignore-rows=1 : Number of header rows to ignore}';

    protected function mapExcelData(array $headers, array $rowData): array
    {
        $gender = null;
        if (isset($rowData['Z'])) {
            $gender = str_contains($rowData['Z'], 'خ') !== false ? 'f' : 'm';
        }

        $mappDate = [
            'id' => $rowData['B'],
            'username' => $rowData['C'],
            'real_name' => $rowData["E"] . ' ' . $rowData['F'],
            'display_name' => $rowData["E"] . ' ' . $rowData['F'],
            'email' => $rowData['G'],
            'mobile' => is_valid_mobile($rowData['H']) ? $rowData['H'] : null,
            'national_code' => $rowData['Q'],
            'gender' => $gender,
            'birth_date' => isset($rowData['S']) ? DateTime::jalaliToGregorian($rowData['S']) : null,
            'created_at' => isset($rowData['R']) ? DateTime::jalaliToGregorian($rowData['R']) : null,
            'meta' => parent::mapExcelData($headers, $rowData),
            'source_name' => 'DidarCRM'
        ];

        return $mappDate;
    }
}
