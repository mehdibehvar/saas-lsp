<?php

declare(strict_types=1);

namespace App\Core\User\Validators;

use App\Core\General\Contracts\EntityValidator;

class ImportCsvValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'file' => 'required|mimes:csv',
        ];
    }
}
