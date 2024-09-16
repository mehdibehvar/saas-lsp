<?php

namespace App\Core\Media\Utilities;

use App\Core\Media\Enums\MediaDefaultReplacementEnum;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Vite;

class MediaDefaultReplacement
{
    public static function getDefaultMedia(MediaDefaultReplacementEnum $mediaDefaultReplacement): string
    {
        $defaultMedia = Config::get('media.default_replacements.' . $mediaDefaultReplacement->value);

        if (!$defaultMedia) {
            return '';
        }

        return is_valid_url($defaultMedia) ? $defaultMedia : Vite::asset($defaultMedia);
    }
}
