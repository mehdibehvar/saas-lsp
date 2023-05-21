<?php

namespace App\Modules\Migration\DataMigrator;

use Illuminate\Console\Command;

class ProductsDataMigrator extends Command
{
    protected $signature = 'migrate:products';

    protected $description = 'Migrate all products\' data from old schema to the new one ';

    public function handle()
    {
        $this->prepareDataFromOldSchema();
        $this->mapAllData();
        $this->persistDataToNewSchema();
    }

    public function prepareDataFromOldSchema()
    {

        $this->writeLog();
    }

    public function mapAllData()
    {

        $this->writeLog();
    }

    public function persistDataToNewSchema()
    {

        $this->writeLog();
    }

    public function writeLog()
    {

    }
}
