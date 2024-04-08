<?php

namespace App\Core\BPMS\Validators;

use App\Core\General\Contracts\EntityValidator;

class ImportBulkTasksValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'excel' => 'required|file|mimetypes:text/csv,text/plain',
            'owners' => 'required|array',
            'owners.*' => 'numeric|exists:users,id',
            'dispatcher_at' => 'required|date',
            'verify' => 'required|in:on',
        ];
    }

    public function attributes(): array
    {
        return [
            'dispatcher_at' => 'بازه زمانی توزیع'
        ];
    }
}
