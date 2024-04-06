<?php

namespace App\Transformers;

use League\Fractal\Resource\Collection;

class LongTextTransformer extends BaseTransformer
{
    public function transform($model): array|Collection|null
    {
        $rawString = str_replace(array("\r", "\n", "\t"), '', stripcslashes(strip_tags($model)));

        $short = implode(' ', array_slice(explode(' ', $rawString), 0, 20));

        $wordCount = str_word_count($rawString, 0, 'ابپتثجچحخدذرزژسشصضطظعغفقکگلمنوهی');

        preg_match_all("/\n|<\/br>/u", $model, $matches);
        $lineCount = count($matches[0]) + 1;

        return [
            'short' => $short,
            'full' => do_shortcode($model),
            'lines' => $lineCount,
            'words' => $wordCount,
            'read_times' => ceil(($wordCount / 200)),
        ];
    }
}
