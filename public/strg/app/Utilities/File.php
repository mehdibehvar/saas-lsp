<?php

namespace App\Utilities;

use getID3;

class File
{
    public static function getFullPath($path): string
    {
        return config('fileSystem.path')."/$path";
    }

    public static function analyze($path): array
    {
        return (new getID3)->analyze(File::getFullPath($path));
    }

    public static function generatePath($name, $extension, $entityType = null, $entityId = null): string
    {
        $date = date('Y/m');
        $name = self::generateFileName($name);

        if (! is_null($entityType) && is_numeric($entityId)) {
            return "$date/$entityType$entityId/$name.$extension";
        }

        return "$date/$name.$extension";
    }

    public static function getUrl($path): string
    {
        return config('fileSystem.baseUrl')."/$path";
    }

    public static function generateFileName($filename): string
    {
        $filename = explode('.', $filename);
        $filename = $filename[0];
        $name = $filename.'-'.Str::random(4);

        return preg_replace(['![\?\#\$\@\*\_\-\s]+!'], '-', $name);
    }
}