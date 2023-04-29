<?php

namespace App\Modules\Messenger\Message\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class UploadFile
{
    public static function handle(UploadedFile $file): array
    {
        try {
            $fileName = $file->hashName();
            $folderPath = 'files/' . md5(now()->year) . '/' . md5(now()->month) . '/' . md5(now()->day) . '/';

            $meta = [
                'size' => $file->getSize(),
                'type' => $file->getMimeType(),
            ];

            if (config('filesystems.default') === 'local') {
                $meta['storage'] = 'local';
                $publicUrlImage = '/storage/' . $folderPath . $fileName;
                $file->move(storage_path('app/public/' . $folderPath), $fileName);
            } elseif (config('filesystems.default') === 'liara') {
                $meta['storage'] = 'liara';
                $publicUrlImage = '/' . $folderPath . $fileName;
                Storage::disk('liara')->put($folderPath, $file);
            } else {
                $publicUrlImage = '';
                Log::error('File system not defined');
            }

            return [$publicUrlImage, $meta];
        } catch (\Exception $exception) {
            Log::error('Upload file failed : ' . $exception->getMessage());

            return [];
        }
    }
}
