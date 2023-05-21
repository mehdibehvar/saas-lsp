<?php

namespace App\Modules\Migration;

use Illuminate\Console\Command;

class ProductDataMigrator extends Command
{
    protected $signature = 'migrate:product';

    protected $description = 'Migrate all product\'s data from old schema to the new one ';

    public function handle()
    {
        $this->prepareDataFromOldSchema();
        $this->mapAllData();
        $this->persistDataToNewSchema();
    }

    private function prepareDataFromOldSchema()
    {

    }

    private function mapAllData()
    {

    }

    private function persistDataToNewSchema()
    {

    }
}
