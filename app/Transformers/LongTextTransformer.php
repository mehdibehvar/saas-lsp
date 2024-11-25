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

namespace App\Transformers;

use App\Utilities\TOC;
use League\Fractal\Resource\Collection;

class LongTextTransformer extends BaseTransformer
{
    public function transform($model): null|array|Collection
    {
        $rawString = str_replace(["\r", "\n", "\t"], '', stripcslashes(strip_tags($model)));

        $short = implode(' ', \array_slice(explode(' ', $rawString), 0, 20));

        $wordCount = str_word_count($rawString, 0, 'ابپتثجچحخدذرزژسشصضطظعغفقکگلمنوهی');

        preg_match_all("/\n|<\\/br>/u", $model, $matches);
        $lineCount = \count($matches[0]) + 1;
        $toc       = new TOC();

        return [
            'short'      => $short,
            'full'       => $this->isTransformMany ? $model : do_shortcode($model),
            'lines'      => $lineCount,
            'words'      => $wordCount,
            'read_times' => ceil($wordCount / 200),
            'toc_menus'  => $this->isTransformMany ? [] : $toc->generate(do_shortcode($model)),
        ];
    }
}
