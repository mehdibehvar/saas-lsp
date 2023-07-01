<?php

namespace App\Modules\CMS\Utilities;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UploadPostMedia
{
    public static function uploadPostMedia($mediaFile, string $mediaName): string
    {
        $fileName = sprintf('%s-%s.%s', Str::slug($mediaName), time(), $mediaFile->getClientOriginalExtension());
        $mediaPath = Storage::disk('uploads')->putFileAs('', $mediaFile, $fileName);
        $mediaUrl = Storage::disk('uploads')->url($mediaPath);
        return json_encode([
            'url' => $mediaUrl,
            'name' => $mediaName,
        ]);
    }

    public static function uploadPostThumbnail($thumbnail, string $slug = null): string
    {
        $thumbnailPrefix = $slug ?? Str::random(12);
        $fileName = sprintf('%s-thumbnail-%s.%s', $thumbnailPrefix, time(), $thumbnail->getClientOriginalExtension());
        $thumbnailPath = Storage::disk('uploads')->putFileAs('', $thumbnail, $fileName);
        return Storage::disk('uploads')->url($thumbnailPath);
    }
}
