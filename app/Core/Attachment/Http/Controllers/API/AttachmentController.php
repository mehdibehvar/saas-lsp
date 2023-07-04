<?php

namespace App\Core\Attachment\Http\Controllers\API;

use App\Core\Attachment\Entities\Attachment;
use App\Core\Attachment\Validators\AttachmentValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use Illuminate\Http\Request;

class AttachmentController
{
    public function storeCKEditorFiles(Request $request)
    {
        $validator = AttachmentValidator::validateOrFail($request->all());
        $data = $validator->only(['file', 'title']);
        $attachment = Attachment::createOrUpdate($data['file'], $data['title']);

        $relationData = $validator->only(['entity_type', 'entity_id']);
        $entity = $this->getEntity($relationData);
        if ($entity) {
            $entity->attachments()->attach($attachment);
        }

        return JsonResponse::success('فایل با موفقیت ذخیره شد.');
    }

    public function getEntity(array $relationData)
    {
        if (!isset($relationData['entity_type']) || !isset($relationData['entity_id'])) {
            return;
        }
        $entityType = base64_decode($relationData['entity_type']);
        if (!method_exists($entityType, 'query')) {
            return;
        }

        return $entityType::query()->find($relationData['entity_id']);
    }
}
