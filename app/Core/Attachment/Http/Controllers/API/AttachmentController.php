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
        Attachment::createOrUpdate($data['file'], $data['title']);

        return JsonResponse::success('فایل با موفقیت ذخیره شد.');
    }
}
