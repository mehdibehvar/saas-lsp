<?php

use TimoKoerber\LaravelOneTimeOperations\OneTimeOperation;
use Illuminate\Support\Facades\Artisan;

return new class () extends OneTimeOperation {
    protected bool $async = false;

    protected string $queue = 'default';

    protected ?string $tag = null;

    public function process(): void
    {
        Artisan::call('notification:check-sms-code true');
    }
};
