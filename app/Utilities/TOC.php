<?php

namespace App\Utilities;

/**
 * Table of Contents utility class.
 */
class TOC
{
    /**
     * Get the indexes of the headings in the given text.
     *
     * @param string $text
     * @return array
     */
    public static function getIndexes(string $text): array
    {
        preg_match_all('/<h([1-6])[^>]*>(.*?)<\/h\1>/i', $text, $matches);
        $headings = [];
        foreach ($matches[1] as $index => $tag) {
            $headings['h' . $tag][] = strip_tags($matches[2][$index]);
        }
        return $headings;
    }
}
