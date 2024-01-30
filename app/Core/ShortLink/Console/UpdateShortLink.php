<?php

namespace App\Core\ShortLink\Console;

use Illuminate\Console\Command;

class UpdateShortLink extends Command
{

    protected $signature = 'shortlink:update';

    protected $description = 'Update short links of a model';

    public function handle()
    {
        $entity = $this->argument('entity');
    }
}
