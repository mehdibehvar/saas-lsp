<?php

use Illuminate\Support\Facades\Artisan;
use TimoKoerber\LaravelOneTimeOperations\OneTimeOperation;

return new class () extends OneTimeOperation {
    protected bool $async = false;
    protected string $queue = 'default';
    protected ?string $tag = null;

    public function process(): void
    {
        Artisan::call('module:persist-to-table');
        Artisan::call('fetch:entitiesMap');
        Artisan::call('module:init-roles');
        Artisan::call('db:seed --class=PositionSeeder');
        Artisan::call('employees:update-permission');
        Artisan::call('cache:clear');
    }
};
