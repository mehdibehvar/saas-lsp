<?php

namespace App\Core\Platform\Icon\Listeners;

use App\Core\Platform\Icon\Entities\Icon;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Log;

class FetchIcons
{
    use Dispatchable;

    public function handle()
    {
        $classes = Icon::query()->pluck('class')->toArray();

        $matches = $this->getCssBlockMatches();
        $items = [];
        foreach ($matches as $cssBlock) {
            $class = $this->getClassNameFromCssBlock($cssBlock);
            if (!$class || $this->classExists($class, $classes, $items)) {
                continue;
            }

            if (!($code = $this->getCode($cssBlock))) {
                continue;
            }
            $items[] = [
                'code' => $code,
                'class' => $class
            ];
        }

        Icon::query()->upsert($items, ['class'], ['code']);
    }

    private function getCssBlockMatches(): mixed
    {
        $content = file_get_contents(base_path('resources/assets/icons/sl/style.css'));
        $regex = '/.[\w|-]{1,}:before[\s]{0,}\{[\s]{0,}content:[\s]{0,}[\"|\w|\\\\]{1,}[;]{0,1}[\s]{0,}}/m';
        preg_match_all($regex, $content, $matches);

        return $matches[0];
    }

    private function getClassNameFromCssBlock(string $cssBlock): ?string
    {
        preg_match('/si-[-|\w|\d]{1,}/', $cssBlock, $class);
        if (!isset($class[0])) {
            Log::error('In Icon Fetcher don\'t match class name in below css block: ' . PHP_EOL . $cssBlock);

            return null;
        }

        return $class[0];
    }

    public function classExists(?string $class, array $classes, array $items): bool
    {
        return in_array($class, array_merge($classes, array_column($items, 'class')));
    }

    public function getCode(string $cssBlock): ?string
    {
        preg_match('/content[\s]{0,}:[\s]{0,}["|\\\\|\w|\d]{1,}[\s]{0,}[;]{0,}/', $cssBlock, $code);
        if (!isset($code[0])) {
            Log::error('In Icon Fetcher don\'t match code in below css block: ' . PHP_EOL . $cssBlock);

            return null;
        }
        $code = preg_replace('/content[\s]{0,}:[\s]{0,}/m', '', $code[0]);
        $code = trim($code);
        $code = str_replace('"', '', $code);
        $code = str_replace('\\', '', $code);

        return str_replace(';', '', $code);
    }
}
