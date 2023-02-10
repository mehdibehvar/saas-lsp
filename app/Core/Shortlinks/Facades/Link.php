<?php

namespace App\Core\Shortlinks\Facades;

use App\Core\Shortlinks\Repositories\Link as LinkRepo;
use Illuminate\Support\Facades\Facade;

/**
 * Class Link.
 *
 * @method static all()
 * @method static create(array $data)
 * @method static detail(int $id)
 * @method static update(int $id, array $data)
 * @method static delete(int $id)
 *
 * @see \App\App\Core\Shortlinks\Repositories\Link
 */
class Link extends Facade
{
    public static function getFacadeAccessor(): string
    {
        return LinkRepo::class;
    }
}
