<?php

namespace App\Core\General\Commands;

use App\Core\General\Utilities\ClientCacheCleaner;
use Illuminate\Console\Command;

class ClientCacheCleanerCommand extends Command
{
    protected $signature = 'client:clear-cache';

    protected $description = 'Client cache cleaner';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $this->info(' ');
        $this->info('Starting ...');

        $cleaner = resolve(ClientCacheCleaner::class);
        if (!$cleaner->clean()) {
            $this->info('Failed!');
            return;
        }

        $this->info('DONE!');
    }
}
