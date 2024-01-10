<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\Attachment\Http\Controllers;

use App\Core\Attachment\Entities\Attachment;
use App\Core\Attachment\Http\Filters\AttachmentFilter;
use App\Core\Attachment\Validators\AttachmentValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use Illuminate\Http\Request;

class AttachmentController
{
    public function list(Request $request)
    {
        $attachments = (new AttachmentFilter())
            ->search($request->get('s'))
            ->type($request->get('type'))
            ->latest()
            ->paginate($request->get('p', config('pagination.default_per_page')))
        ;

        return WebResponse::view('modules.core.file-manager.list', compact('attachments'));
    }

    public function edit(Attachment $attachment)
    {
        return WebResponse::view('modules.core.file-manager.edit', compact('attachment'));
    }

    public function createOrUpdate(Request $request, Attachment $attachment)
    {
        $attachmentValidator = AttachmentValidator::validateOrFail($request->all());
        if ($request->route('attachment')) {
            $attachment->title = $attachmentValidator->get('title');
            $attachment->save();
        } else {
            $fileData = json_decode($attachmentValidator->get('file'), true);
            Attachment::createOrUpdate($fileData, $attachmentValidator->get('title'), $attachment);
        }

        return JsonResponse::success('فایل با موفقیت ذخیره شد.');
    }

    public function delete(Attachment $attachment)
    {
        $attachment->delete();

        return JsonResponse::success('فایل مورد نظر با موفقیت حذف شد.');
    }
}
