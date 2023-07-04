<?php

namespace App\Core\Bookmark\Http\Controllers;

use App\Core\Bookmark\Entities\Bookmark;
use App\Core\Bookmark\Validators\BookmarkValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\User\Facades\UserService;
use Illuminate\Http\Request;

class BookmarkController
{
    public function mark(Request $request)
    {
        $validator = BookmarkValidator::validateOrFail($request->all());
        $data = $validator->only(['entity_id', 'entity_type', 'note']);

        Bookmark::withTrashed()
            ->updateOrCreate([
                'entity_type' => base64_decode($data['entity_type']),
                'entity_id' => $data['entity_id'],
                'user_id' => UserService::userId(),
            ], [
                'ip' => $request->ip(),
                'note' => $data['note'],
                'deleted_at' => null
            ]);

        return JsonResponse::success('آیتم مورد نظر به لیست بوکمارک افزوده شد.');
    }

    public function unmark(Bookmark $bookmark)
    {
        $bookmark->delete();

        return JsonResponse::success('آیتم مورد نظر از لیست بوکمارک حذف شد.');
    }

    public function update(Bookmark $bookmark, Request $request)
    {
        $request->validate(['note' => 'nullable|string']);
        $bookmark->note = $request->get('note');
        $bookmark->save();

        return JsonResponse::success('آیتم مورد نظر از لیست بوکمارک حذف شد.');
    }
}
