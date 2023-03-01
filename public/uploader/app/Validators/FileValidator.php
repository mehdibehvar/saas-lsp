<?php

namespace App\Validators;

use App\Core\Request;
use App\Utilities\Url;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class FileValidator
{
    public static function validate(Request $request): array
    {
        $file = $request->files->get('file');

        if (! $file instanceof UploadedFile) {
            return [true, 'فایلی ارسال نشده است.'];
        }

        if ($file->getError()) {
            return [true, "Error: {$file->getErrorMessage()}"];
        }

        $host = Url::getHost($request->headers->get('referer'));
        if (config('mode') == 'production' && ! in_array($host, config('authorization.allowed_domains'))) {
            return [true, 'درخواست شما از منبع معتبری نمی باشد.'];
        }

        if (! in_array($file->getClientMimeType(), config('fileSystem.allowed_file_types'))) {
            return [true, 'امکان آپلود فایل با فرمت '.$file->getClientOriginalExtension().' وجود ندارد.'];
        }

        if ($file->getSize() < 0) {
            return [true, "File size is too small. Must be greater than or equal to: 0"];
        }

        if ($file->getSize() > self::humanReadableToBytes(config('fileSystem.max_file_size'))) {
            return [true, "File size is too large. Must be less than: 500M"];
        }

        $type = $request->get('type') ?? 'attachment';
        if (! in_array($type, config('fileSystem.allowed_types'))) {
            return [true, 'نوع انتخاب شده معتبر نمی باشد.'];
        }

        if ($type == 'main_video' && ! in_array($file->getClientMimeType(), config('fileSystem.allowed_video_types'))) {
            return [true, 'فرمت ویدیوی ارسالی باید mp4 باشد.'];
        }

        return [false, null];
    }

    protected static function humanReadableToBytes($input)
    {
        $number = (int)$input;
        $units = array(
            'b' => 1,
            'k' => 1024,
            'm' => 1048576,
            'g' => 1073741824
        );
        $unit = strtolower(substr($input, -1));
        if (isset($units[$unit])) {
            $number = $number * $units[$unit];
        }

        return $number;
    }
}