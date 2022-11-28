<?php

namespace Core\Shortlinks\Facades;

use Core\Shortlinks\Repositories\Link as LinkRepo;
use Illuminate\Support\Facades\Facade;

/**
 * Class Link.
 *
 * @method static all()
 * @method static create(array $data)
 * @method static detail(int $id)
 * @method static update(int $id, array $data)
 * @method static delete(int $id)
 * @method static stats(int $id)
 *
 * @see \Core\Shortlinks\Repositories\Link
 */
class Link extends Facade
{
    public static function getFacadeAccessor(): string
    {
        return LinkRepo::class;
    }
}
