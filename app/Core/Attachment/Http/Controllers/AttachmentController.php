<?php

namespace Core\Attachment\Http\Controllers;

use App\Core\Attachment\Validators\AttachmentValidator;
use App\Services\ResponseFactory\JsonResponse;
use App\Services\ResponseFactory\WebResponse;
use Core\Attachment\Entities\Attachment;
use Core\Attachment\Http\Filters\AttachmentFilter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AttachmentController
{
    public function list(Request $request)
    {
        $paginatePerPage = $request->get('p') ?? config('pagination.default_per_page');
        $attachments = (new AttachmentFilter)
            ->search($request->get('s'))
            ->type($request->get('type'))
            ->latest()
            ->paginate($paginatePerPage);

        return WebResponse::appView('module.core.file-manager.list', compact('attachments'));
    }

    public function createOrUpdate(Request $request, Attachment $attachment)
    {
        $attachmentValidator = AttachmentValidator::validateOrFail($request->all());

        if ($request->route('attachment')) {
            $attachment->title = $attachmentValidator->get('title');
            $attachment->save();
        }else {
            $fileData = json_decode($attachmentValidator->get('file'), true);
            Attachment::createOrUpdate($fileData, $attachmentValidator->get('title'), $attachment);
        }

        return JsonResponse::success('فایل با موفقیت ذخیره شد.');
    }

    public function edit(Attachment $attachment)
    {
        return WebResponse::appView('module.core.file-manager.edit', compact('attachment'));
    }

    public function delete(Attachment $attachment): RedirectResponse
    {
        $attachment->delete();

        return WebResponse::redirectSuccess('core.file.manager.list', 'فایل مورد نظر با موفقیت حذف شد.');
    }
}
