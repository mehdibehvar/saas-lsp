<?php

namespace App\Contracts;

use TimoKoerber\LaravelOneTimeOperations\OneTimeOperation;

abstract class BaseOneTimeOperation extends OneTimeOperation
{
    protected string $queue = 'long-running';
}