<?php

namespace App\Core\General\Services\AIServices\Translator;

use App\Core\General\Services\AIServices\Translator\LiberTranslate\LiberTranslateDriver;
use Illuminate\Support\Facades\Facade;

/**
 * Class Translator.
 *
 * @method static setLanguages($from, $to)
 * @method static translate(string $text)
 *
 * @see LiberTranslateDriver
 */
class Translator extends Facade
{
    public static function getFacadeAccessor(): string
    {
        return LiberTranslateDriver::class;
    }
}
