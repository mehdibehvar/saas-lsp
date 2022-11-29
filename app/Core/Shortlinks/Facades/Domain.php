<?php

namespace Core\Shortlinks\Facades;

use Core\Shortlinks\Repositories\Domain as DomainRepo;
use Illuminate\Support\Facades\Facade;

/**
 * Class Link.
 *
 * @method static all()
 * @method static detail(int $id)
 *
 * @see \Core\Shortlinks\Repositories\Domain
 */
class Domain extends Facade
{
    public static function getFacadeAccessor(): string
    {
        return DomainRepo::class;
    }
}
