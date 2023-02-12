<?php

namespace App\Core\Shortlink\Facades;

use App\Core\Shortlinks\Repositories\Stat as StatRepo;
use Illuminate\Support\Facades\Facade;

/**
 * Class Link.
 *
 * @method static referrers(int $linkId)
 * @method static countries(int $linkId)
 * @method static languages(int $linkId)
 * @method static browsers(int $linkId)
 * @method static operatingSystems(int $linkId)
 * @method static devices(int $linkId)
 *
 * @see \App\App\Core\Shortlink\Repositories\Link
 */
class Stat extends Facade
{
    public static function getFacadeAccessor(): string
    {
        return StatRepo::class;
    }
}
