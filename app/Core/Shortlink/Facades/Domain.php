<?php

namespace App\Core\Shortlink\Facades;

use App\Core\Shortlinks\Repositories\Domain as DomainRepo;
use Illuminate\Support\Facades\Facade;

/**
 * Class Link.
 *
 * @method static all()
 * @method static detail(int $id)
 *
 * @see \App\App\Core\Shortlink\Repositories\Domain
 */
class Domain extends Facade
{
    public static function getFacadeAccessor(): string
    {
        return DomainRepo::class;
    }
}
