<?php

namespace App\Core\Attachment\Http\Controllers\API;

use App\Core\Attachment\Entities\Attachment;
use App\Core\Attachment\Entities\HasAttachment;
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
        HasAttachment::query()->updateOrCreate([
            'attachment_id' => $attachment->id,
            'entity_type' => $relationData['entity_type'] ?? null,
            'entity_id' => $relationData['entity_id'] ?? null,
        ]);

        return JsonResponse::success('فایل با موفقیت ذخیره شد.');
    }
}
