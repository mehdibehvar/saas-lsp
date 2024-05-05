<?php

namespace App\Core\BPMS\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Helpers\DynamicRepo;
use App\Modules\LMS\Product\Entities\Product;
use Illuminate\Support\Facades\DB;

class ImportBulkTasksValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'excel' => 'required|file|mimeTypes:'.
                'application/vnd.ms-office,'.
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,'.
                'application/vnd.ms-excel',
            'owners' => 'required|array',
            'owners.*' => 'numeric|exists:users,id',
            'dispatcher_duration' => 'required|integer',
            'product_id' => 'required',
            'verify' => 'required|in:on',
        ];
    }

    public function attributes(): array
    {
        return [
            'dispatcher_at' => 'بازه زمانی توزیع',
            'owners' => 'پیگیری کننده‌ها',
            'dispatcher_duration' => 'باره زمانی توزیع',
            'product_id' => 'محصول مرتبط',
        ];
    }

    public function hasCustomError(): bool
    {
        if (!isset($this->requestData['product_id'])) {
            return false;
        }

        [$entityType, $entityId] = explode(',', $this->requestData['product_id']);

        $entity = DynamicRepo::get($entityType)->find($entityId);

        if ($entityId && $entityType && !$entity) {
            $this->setError('دوره انتخاب شده پیدا نشد');

            return true;
        }
        $this->requestData['entity_type'] = $entityType;
        $this->requestData['entity_id'] = $entityId;

        return false;
    }
}
