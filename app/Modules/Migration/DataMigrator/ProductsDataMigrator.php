<?php

namespace App\Modules\Migration\DataMigrator;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ProductsDataMigrator extends Command
{
    protected $signature = 'migrate:products';

    protected $description = 'Migrate all products\' data from old schema to the new one ';

    public function handle()
    {
        $this->prepareDataFromOldSchema();
    }

    public function prepareDataFromOldSchema(): void
    {
        DB::connection('7learn')->table('products')->each(function ($product) {
            $product = $this->mapProductOldSchemaToNew($product);

            $this->persistDataToNewSchema($product);

            $this->writeLog();
        });
    }

    public function mapProductOldSchemaToNew($product): array
    {
        return [
            'title' => $product->title,
        ];
    }

    public function persistDataToNewSchema($product): void
    {
        DB::table('lms_products')->insert($product);
    }

    public function writeLog()
    {

    }
}
