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
        'audio'    => Audio::class,
        'video'    => Video::class,
        'title'    => Title::class,
        'subtitle' => Subtitle::class,
        'note'     => Note::class,
        'rlink'    => RelatedLink::class,
        'hook'     => Hook::class,
    ];

    public static function parse(string $content): string
    {
        $names = implode('|', array_keys(static::$shortcodesMap));

        // Used WordPress regex https://developer.wordpress.org/reference/functions/get_shortcode_regex/
        $pattern = '/\[(\[?)(' . $names . ')(?![\w-])([^\]\/]*(?:\/(?!\])[^\]\/]*)*?)(?:(\/)\]|\](?:([^\[]*+(?:\[(?!\/\2\])[^\[]*+)*+)\[\/\2\])?)(\]?)/m';
        preg_match_all($pattern, $content, $matches, PREG_SET_ORDER, 0);

        foreach ($matches as $match) {
            if (!$match || !\is_array($match) || !isset($match[2]) || !\in_array($match[2], array_keys(static::$shortcodesMap), true)) {
                continue;
            }

            /** @var BaseShortcode $shortcode */
            $shortcode         = new static::$shortcodesMap[$match[2]]($match);
            $shortcodeRendered = $shortcode->toHml();

            $content = str_replace($match[0], $shortcodeRendered, $content);
        }

        return $content;
    }
}
