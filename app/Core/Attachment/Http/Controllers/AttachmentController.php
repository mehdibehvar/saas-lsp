<?php

namespace Core\Attachment\Http\Controllers;

use App\Core\Attachment\Validators\AttachmentValidator;
use App\Services\ResponseFactory\JsonResponse;
use Core\Attachment\Entities\Attachment;
use Illuminate\Http\Request;

class AttachmentController
{
    public function list()
    {
        return app_view('module.core.file-manager.list');
    }

    public function createOrUpdate(Request $request)
    {
        $attachmentValidator = AttachmentValidator::validateOrFail($request->all());

        $fileData = json_decode($attachmentValidator->get('file'), true);
        Attachment::new($fileData);

        return JsonResponse::success('فایل با موفقیت ذخیره شد.');
    }
}
