<?php

namespace App\Modules\Marketing\PageEditor\Enums;

enum MetaType: string
{
    case Textarea = 'textarea';
    case Html = 'html';
    case Richedit = 'richedit';
    case Image = 'image';
    case Video = 'video';
    case Json = 'json';

    public function toPersian()
    {
        return match ($this) {
            self::Textarea => 'متن',
            self::Html => 'اچ تی ام ال',
            self::Richedit => 'ریچ ادیتور',
            self::Image => 'عکس',
            self::Video => 'ویدئو',
            self::Json => 'جیسون',
        };
    }

    public function keys()
    {
        return match ($this) {
            self::Textarea, self::Richedit, self::Html => ['content'],
            self::Image => ['classes', 'image', 'alt'],
            self::Video => ['classes', 'width', 'height', 'video', 'type'],
            self::Json => [],
        };
    }

    public function isTextarea()
    {
        return $this == self::Textarea;
    }

    public function isHtml()
    {
        return $this == self::Html;
    }

    public function isRichedit()
    {
        return $this == self::Richedit;
    }

    public function isImage()
    {
        return $this == self::Image;
    }

    public function isVideo()
    {
        return $this == self::Video;
    }

    public function isJson()
    {
        return $this == self::Json;
    }
}
