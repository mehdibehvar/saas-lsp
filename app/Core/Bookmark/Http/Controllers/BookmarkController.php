<?php

namespace App\Core\Bookmark\Http\Controllers;

use App\Core\Bookmark\Entities\Bookmark;
use App\Core\Bookmark\Validators\BookmarkValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\User\Facades\UserService;
use Illuminate\Http\Request;

class BookmarkController
{
    public function toggle(Request $request)
    {
        $validator = BookmarkValidator::validateOrFail($request->all());
        $data = $validator->only(['entity_id', 'entity_type']);

        $isMarked = Bookmark::toggle(base64_decode($data['entity_type']), $data['entity_id'], UserService::userId(), $request->ip());
        $message = $isMarked ? 'آیتم مورد نظر به لیست بوکمارک افزوده شد.' : 'آیتم مورد نظر از لیست بوکمارک حذف شد. ';

        return JsonResponse::success($message);
    }
}
