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
            'excel' => 'required|file|mimetypes:text/csv,text/plain',
            'owners' => 'required|array',
            'owners.*' => 'numeric|exists:users,id',
            'dispatcher_at' => 'required|date',
            'verify' => 'required|in:on',
            'entity_type' => 'nullable|string|in:lms_products,hlms_courses,shop_products,survey_answersheets',
            'entity_id' => 'nullable|numeric',
        ];
    }

    public function attributes(): array
    {
        return [
            'dispatcher_at' => 'بازه زمانی توزیع'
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
