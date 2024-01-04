<?php

namespace App\Core\General\Services\Shortcode;

use App\Core\General\Contracts\BaseShortcode;
use App\Core\General\Services\Shortcode\Items\Audio;
use App\Core\General\Services\Shortcode\Items\Hook;
use App\Core\General\Services\Shortcode\Items\Note;
use App\Core\General\Services\Shortcode\Items\RelatedLink;
use App\Core\General\Services\Shortcode\Items\Subtitle;
use App\Core\General\Services\Shortcode\Items\Title;
use App\Core\General\Services\Shortcode\Items\Video;

class DoShortcode
{
    protected static array $shortcodesMap = [
        'audio' => Audio::class,
        'video' => Video::class,
        'title' => Title::class,
        'subtitle' => Subtitle::class,
        'note' => Note::class,
        'rlink' => RelatedLink::class,
        'hook' => Hook::class,
    ];

    public static function parse(string $content): string
    {
        $names = implode('|', array_keys(static::$shortcodesMap));

        // Used WordPress regex https://developer.wordpress.org/reference/functions/get_shortcode_regex/
        $re = '/\[(\[?)(' . $names . ')(?![\w-])([^\]\/]*(?:\/(?!\])[^\]\/]*)*?)(?:(\/)\]|\](?:([^\[]*+(?:\[(?!\/\2\])[^\[]*+)*+)\[\/\2\])?)(\]?)/m';
        preg_match_all($re, $content, $matches, PREG_SET_ORDER, 0);

        foreach ($matches as $match) {
            if (!$match || !is_array($match) || !isset($match[2]) || !in_array($match[2], array_keys(static::$shortcodesMap))) {
                continue;
            }
            /** @var BaseShortcode $shortcode */
            $shortcode = new static::$shortcodesMap[$match[2]]($match);
            $shortcodeRendered = $shortcode->toHml();

            $content = str_replace($match[0], $shortcodeRendered, $content);
        }

        return $content;
    }
}
