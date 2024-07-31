<?php

declare(strict_types=1);

namespace App\Modules\LMS\Enrollment\Validators;

use App\Core\General\Contracts\EntityValidator;

class ImportCsvEnrollmentValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'file' => 'required|mimes:csv',
        ];
    }
}
